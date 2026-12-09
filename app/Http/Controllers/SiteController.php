<?php

namespace App\Http\Controllers;

use App\Models\Inquiry;
use App\Models\Photo;
use App\Models\Post;
use App\Models\Setting;
use App\Models\Shoot;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class SiteController extends Controller
{
    private function shootList()
    {
        return Shoot::where('active', true)->orderBy('sort')->orderBy('id')->get();
    }

    private function portfolioPhotos()
    {
        return Photo::where('in_portfolio', true)->orderBy('sort')->orderByDesc('id')->get();
    }

    public function home()
    {
        return view('site.home', [
            'shoots' => $this->shootList(),
            'photos' => $this->portfolioPhotos()->take(6),
            'posts' => Post::live()->take(3)->get(),
        ]);
    }

    public function about()
    {
        return view('site.about');
    }

    public function shoots()
    {
        return view('site.shoots', ['shoots' => $this->shootList()]);
    }

    public function wedding()
    {
        return view('site.wedding', ['photos' => $this->portfolioPhotos()->where('category', 'Bruiloft')->take(6)]);
    }

    public function portfolio()
    {
        return view('site.portfolio', ['photos' => $this->portfolioPhotos()]);
    }

    public function contactPage(Request $request)
    {
        return view('site.contact', ['shoots' => $this->shootList(), 'chosen' => (string) $request->query('shoot', '')]);
    }

    public function blog()
    {
        return view('site.blog', ['posts' => Post::live()->paginate(9)]);
    }

    public function post(string $slug)
    {
        $post = Post::live()->where('slug', $slug)->firstOrFail();

        return view('site.post', [
            'post' => $post,
            'more' => Post::live()->where('id', '!=', $post->id)->take(3)->get(),
        ]);
    }

    public function terms()
    {
        return view('site.terms');
    }

    public function contact(Request $request)
    {
        // Honeypot: echte bezoekers zien dit veld niet.
        if ($request->filled('website')) {
            return redirect()->route('contact.show')->with('sent', true);
        }

        $data = $request->validate([
            'name' => 'required|string|max:120',
            'email' => 'required|email|max:190',
            'phone' => 'nullable|string|max:40',
            'shoot' => 'nullable|string|max:120',
            'period' => 'nullable|string|max:120',
            'message' => 'nullable|string|max:5000',
        ], [], ['name' => 'naam', 'email' => 'e-mailadres']);

        $inq = Inquiry::create($data);

        try {
            $to = Setting::get('email');
            Mail::raw(
                "Nieuwe aanvraag via de website\n\n".
                "Naam: {$inq->name}\nE-mail: {$inq->email}\nTelefoon: {$inq->phone}\nShoot: {$inq->shoot}\nPeriode: {$inq->period}\n\n{$inq->message}\n",
                function ($m) use ($to, $inq) {
                    $m->to($to)->replyTo($inq->email, $inq->name)->subject('Nieuwe aanvraag: '.($inq->shoot ?: 'fotoshoot').' van '.$inq->name);
                }
            );
        } catch (\Throwable $e) {
            Log::warning('Aanvraag-mail niet verstuurd: '.$e->getMessage());
        }

        return redirect()->route('contact.show')->with('sent', $inq->name);
    }
}
