@extends('admin.layout')
@section('title', $doc->label().' '.$doc->number)
@section('content')
@php($M = fn ($v) => \App\Models\Document::money($v))
@php($from = site('invoice_name') ?: site('site_name'))
<div class="top noprint">
 <div><h1>{{ $doc->label() }} {{ $doc->number }}</h1><p>{{ $doc->customer_name }} · <span class="pill st-{{ $doc->status }} {{ $doc->isOverdue() ? 'late' : '' }}">{{ $doc->isOverdue() ? 'Te laat' : $doc->statusLabel() }}</span></p></div>
 <div style="display:flex;gap:8px;flex-wrap:wrap">
  <button class="btn" type="button" onclick="print()">Afdrukken of opslaan als pdf</button>
  @if($doc->customer_email)<a class="btn line" href="mailto:{{ $doc->customer_email }}?subject={{ rawurlencode($doc->label().' '.$doc->number.' van '.$from) }}&body={{ rawurlencode("Hoi ".explode(' ', $doc->customer_name)[0].",\n\nIn de bijlage vind je ".($doc->isInvoice() ? 'de factuur' : 'de offerte')." ".$doc->number.".\n\nLiefs,\n".site('site_name')) }}">Mail naar klant</a>@endif
  <a class="btn line" href="{{ route('admin.documents.edit', $doc) }}">Bewerken</a>
 </div>
</div>
<div class="card noprint docbar">
 <form method="post" action="{{ route('admin.documents.status', $doc) }}" class="inline">@csrf
  <label class="inline">Status
   <select name="status" onchange="this.form.submit()">@foreach(\App\Models\Document::STATUSES[$doc->type] as $k => $l)<option value="{{ $k }}" @selected($doc->status === $k)>{{ $l }}</option>@endforeach</select>
  </label>
  <noscript><button class="btn sm">Opslaan</button></noscript>
 </form>
 @if(! $doc->isInvoice())<form method="post" action="{{ route('admin.documents.convert', $doc) }}">@csrf<button class="btn sm">Maak hier een factuur van</button></form>@endif
 @if($doc->quote)<a href="{{ route('admin.documents.show', $doc->quote) }}">Hoort bij offerte {{ $doc->quote->number }}</a>@endif
 <span class="hint">Tip: kies bij afdrukken "Opslaan als pdf" en stuur die pdf mee in je mail.</span>
 @if(! $doc->isInvoice() || $doc->status === 'concept')
 <form method="post" action="{{ route('admin.documents.destroy', $doc) }}" data-confirm="{{ $doc->label() }} {{ $doc->number }} verwijderen?" style="margin-left:auto">@csrf @method('DELETE')<button class="btn sm del">Verwijderen</button></form>
 @endif
</div>

<article class="paper">
 <header class="ph-head">
  <div>
   @if(site('logo'))<img src="{{ img(site('logo')) }}" alt="{{ $from }}" class="plogo">@else<div class="pname">{{ $from }}</div>@endif
  </div>
  <div class="pfrom">
   <b>{{ $from }}</b><br>
   @if(site('invoice_address')){!! nl2br(e(site('invoice_address'))) !!}<br>@endif
   {{ site('email') }}<br>{{ site('phone') }}
   @if(site('kvk'))<br>KvK {{ site('kvk') }}@endif
   @if(site('btw') && $doc->vat_rate > 0)<br>Btw {{ site('btw') }}@endif
  </div>
 </header>
 <h2 class="ptitle">{{ $doc->label() }}</h2>
 <div class="pmeta">
  <div><span>Voor</span><b>{{ $doc->customer_name }}</b>@if($doc->customer_address)<br>{!! nl2br(e($doc->customer_address)) !!}@endif @if($doc->customer_email)<br>{{ $doc->customer_email }}@endif</div>
  <div>
   <span>{{ $doc->label() }}nummer</span><b>{{ $doc->number }}</b>
   <span>Datum</span><b>{{ $doc->date->translatedFormat('j F Y') }}</b>
   @if($doc->due_date)<span>{{ $doc->isInvoice() ? 'Betalen vóór' : 'Geldig tot' }}</span><b>{{ $doc->due_date->translatedFormat('j F Y') }}</b>@endif
  </div>
 </div>
 <table class="ptable">
  <thead><tr><th>Omschrijving</th><th class="r">Aantal</th><th class="r">Prijs</th><th class="r">Totaal</th></tr></thead>
  <tbody>
   @foreach($doc->lines as $l)
   <tr><td>{{ $l['description'] }}</td><td class="r">{{ rtrim(rtrim(number_format((float) $l['qty'], 2, ',', ''), '0'), ',') }}</td><td class="r">{{ $M((float) $l['price']) }}</td><td class="r">{{ $M($doc->lineTotal($l)) }}</td></tr>
   @endforeach
  </tbody>
  <tfoot>
   @if($doc->vat_rate > 0)
   <tr><td colspan="3" class="r">Totaal exclusief btw</td><td class="r">{{ $M($doc->total() - $doc->vatAmount()) }}</td></tr>
   <tr><td colspan="3" class="r">Btw {{ $doc->vat_rate }}%</td><td class="r">{{ $M($doc->vatAmount()) }}</td></tr>
   @endif
   <tr class="grand"><td colspan="3" class="r">Totaal</td><td class="r">{{ $M($doc->total()) }}</td></tr>
  </tfoot>
 </table>
 @if($doc->vat_rate === 0)<p class="psmall">Geen btw berekend: vrijgesteld op grond van de kleineondernemersregeling.</p>@endif
 @if($doc->notes)<p>{!! nl2br(e($doc->notes)) !!}</p>@endif
 @if($doc->isInvoice())
  <p>Wil je het bedrag van {{ $M($doc->total()) }} @if($doc->due_date) vóór {{ $doc->due_date->translatedFormat('j F Y') }} @endif overmaken @if(site('iban'))naar {{ site('iban') }} t.n.v. {{ $from }}@endif, onder vermelding van {{ $doc->number }}?</p>
 @else
  <p>Akkoord? Laat het me weten per mail of WhatsApp, dan zet ik de datum vast.</p>
 @endif
 @if(site('invoice_footer'))<p class="psign">{{ site('invoice_footer') }}</p>@endif
</article>
@if(! site('iban') || ! site('invoice_address'))
<p class="help noprint" style="margin-top:16px">Je adres of IBAN staat nog niet op je facturen. Vul ze in bij <a href="{{ route('admin.texts') }}#facturen-en-offertes">Pagina's en teksten → Facturen en offertes</a>.</p>
@endif
@endsection
