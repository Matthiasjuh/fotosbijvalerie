<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Document;
use App\Models\Inquiry;
use App\Models\Setting;
use App\Models\Shoot;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Validation\Rule;

class DocumentController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        // Uitgeschakeld: alleen de overzichtspagina (met uitleg) is bereikbaar.
        return [new Middleware(function ($request, $next) {
            if (! config('site.documents_enabled') && ! $request->routeIs('admin.documents.index')) {
                return redirect()->route('admin.documents.index');
            }

            return $next($request);
        })];
    }

    public function index(Request $request)
    {
        if (! config('site.documents_enabled')) {
            return view('admin.documents.disabled');
        }

        $type = $request->query('soort') === 'offerte' ? 'offerte' : 'factuur';
        $docs = Document::where('type', $type)->orderByDesc('date')->orderByDesc('number')->paginate(30)->withQueryString();
        $open = Document::where('type', 'factuur')->whereIn('status', ['concept', 'verstuurd'])->get();

        return view('admin.documents.index', [
            'type' => $type,
            'docs' => $docs,
            'openTotal' => $open->sum(fn ($d) => $d->total()),
            'openCount' => $open->count(),
            'paidYear' => Document::where('type', 'factuur')->where('status', 'betaald')->whereYear('date', now()->year)->get()->sum(fn ($d) => $d->total()),
        ]);
    }

    public function create(Request $request)
    {
        $type = $request->query('soort') === 'offerte' ? 'offerte' : 'factuur';
        $doc = new Document([
            'type' => $type,
            'date' => now(),
            'due_date' => now()->addDays((int) ($type === 'factuur' ? Setting::get('payment_days', '14') : Setting::get('quote_days', '30'))),
            'vat_rate' => Setting::get('vat_mode') === '21' ? 21 : 0,
            'lines' => [['description' => '', 'qty' => 1, 'price' => '']],
        ]);

        // Vanuit een aanvraag: klantgegevens en de gekozen shoot alvast invullen.
        if ($inq = Inquiry::find($request->query('aanvraag'))) {
            $doc->fill(['customer_name' => $inq->name, 'customer_email' => $inq->email, 'inquiry_id' => $inq->id]);
            if ($shoot = Shoot::where('name', $inq->shoot)->first()) {
                $doc->lines = [['description' => $shoot->name, 'qty' => 1, 'price' => $shoot->amount()]];
            }
        }

        return view('admin.documents.form', ['doc' => $doc, 'shoots' => Shoot::orderBy('sort')->get()]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $data['number'] = Document::nextNumber($data['type'], \Illuminate\Support\Carbon::parse($data['date'])->year);
        $data['status'] = 'concept';
        $doc = Document::create($data);

        return redirect()->route('admin.documents.show', $doc)->with('ok', $doc->label().' '.$doc->number.' gemaakt.');
    }

    public function show(Document $document)
    {
        return view('admin.documents.show', ['doc' => $document]);
    }

    public function edit(Document $document)
    {
        return view('admin.documents.form', ['doc' => $document, 'shoots' => Shoot::orderBy('sort')->get()]);
    }

    public function update(Request $request, Document $document)
    {
        $data = $this->validated($request);
        unset($data['type']);
        $document->update($data);

        return redirect()->route('admin.documents.show', $document)->with('ok', 'Opgeslagen.');
    }

    public function status(Request $request, Document $document)
    {
        $request->validate(['status' => ['required', Rule::in(array_keys(Document::STATUSES[$document->type]))]]);
        $document->update(['status' => $request->status, 'paid_at' => $request->status === 'betaald' ? now() : null]);

        return back()->with('ok', $document->label().' staat nu op "'.$document->statusLabel().'".');
    }

    /** Offerte → factuur, met dezelfde klant en regels. */
    public function convert(Document $document)
    {
        abort_if($document->isInvoice(), 404);
        $existing = Document::where('quote_id', $document->id)->first();
        if ($existing) {
            return redirect()->route('admin.documents.show', $existing);
        }
        $invoice = Document::create([
            'type' => 'factuur',
            'number' => Document::nextNumber('factuur'),
            'status' => 'concept',
            'customer_name' => $document->customer_name,
            'customer_email' => $document->customer_email,
            'customer_address' => $document->customer_address,
            'date' => now(),
            'due_date' => now()->addDays((int) Setting::get('payment_days', '14')),
            'lines' => $document->lines,
            'vat_rate' => $document->vat_rate,
            'notes' => null,
            'quote_id' => $document->id,
            'inquiry_id' => $document->inquiry_id,
        ]);
        if ($document->status !== 'geaccepteerd') {
            $document->update(['status' => 'geaccepteerd']);
        }

        return redirect()->route('admin.documents.show', $invoice)->with('ok', 'Factuur '.$invoice->number.' gemaakt van offerte '.$document->number.'.');
    }

    public function destroy(Document $document)
    {
        // Een verstuurde factuur blijft bewaard (boekhouding); alleen concepten en offertes mogen weg.
        if ($document->isInvoice() && $document->status !== 'concept') {
            return back()->withErrors(['Een verstuurde of betaalde factuur kun je niet verwijderen. Maak bij een fout een nieuwe factuur met een minbedrag (creditfactuur).']);
        }
        $type = $document->type;
        $document->delete();

        return redirect()->route('admin.documents.index', ['soort' => $type])->with('ok', 'Verwijderd.');
    }

    private function validated(Request $request): array
    {
        $d = $request->validate([
            'type' => ['required', Rule::in(['offerte', 'factuur'])],
            'customer_name' => 'required|string|max:160',
            'customer_email' => 'nullable|email|max:190',
            'customer_address' => 'nullable|string|max:500',
            'date' => 'required|date',
            'due_date' => 'nullable|date',
            'vat_rate' => ['required', Rule::in(['0', '9', '21'])],
            'notes' => 'nullable|string|max:3000',
            'inquiry_id' => 'nullable|exists:inquiries,id',
            'lines' => 'required|array|min:1|max:40',
            'lines.*.description' => 'nullable|string|max:300',
            'lines.*.qty' => 'nullable|numeric|min:-999|max:999',
            'lines.*.price' => 'nullable|string|max:20',
        ], [], ['customer_name' => 'naam klant', 'customer_email' => 'e-mail klant', 'date' => 'datum', 'lines' => 'regels']);

        $lines = [];
        foreach ($d['lines'] as $l) {
            if (trim((string) ($l['description'] ?? '')) === '' && trim((string) ($l['price'] ?? '')) === '') {
                continue;
            }
            $lines[] = [
                'description' => trim((string) ($l['description'] ?? '')),
                'qty' => (float) ($l['qty'] ?? 1) ?: 1,
                'price' => Shoot::parseAmount((string) ($l['price'] ?? '0')),
            ];
        }
        if (! $lines) {
            throw \Illuminate\Validation\ValidationException::withMessages(['lines' => 'Vul minstens één regel in.']);
        }
        $d['lines'] = $lines;
        $d['vat_rate'] = (int) $d['vat_rate'];

        return $d;
    }
}
