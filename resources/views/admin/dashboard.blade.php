@extends('admin.layout')
@section('title', 'Overzicht')
@section('content')
<div class="top"><div><h1>Hoi Valerie!</h1><p>Hier pas je alles op je website zelf aan. Wijzigingen staan meteen online.</p></div><a class="btn line" href="{{ route('home') }}" target="_blank" rel="noopener">Bekijk website ↗</a></div>
<div class="card lockcard {{ $locked ? 'is-locked' : '' }}">
 <div class="lk-ic" aria-hidden="true">@if($locked)<svg viewBox="0 0 24 24"><rect x="5" y="11" width="14" height="10" rx="2"/><path d="M8 11V8a4 4 0 0 1 8 0v3"/></svg>@else<svg viewBox="0 0 24 24"><rect x="5" y="11" width="14" height="10" rx="2"/><path d="M8 11V8a4 4 0 0 1 7.5-2"/></svg>@endif</div>
 <div class="t">
  @if($locked)
   <h2>Je website staat op slot</h2>
   <p>Bezoekers zien nu een mysterieuze binnenkort-pagina. Jij ziet de echte site omdat je bent ingelogd. <a href="{{ route('home') }}" target="_blank" rel="noopener">Bekijk je site</a> · <a href="{{ route('admin.texts') }}#slot-binnenkort-pagina">Tekst en foto van de slotpagina aanpassen</a></p>
  @else
   <h2>Je website is open</h2>
   <p>Iedereen kan je site bekijken. Wil je nog even schaven zonder dat iemand meekijkt? Zet hem dan weer op slot.</p>
  @endif
 </div>
 <form method="post" action="{{ route('admin.lock') }}" @if($locked) data-confirm="Het slot eraf halen? Dan is je website meteen voor iedereen te zien." @endif>@csrf<input type="hidden" name="on" value="{{ $locked ? 0 : 1 }}"><button class="btn {{ $locked ? '' : 'line' }}">{{ $locked ? 'Haal het slot eraf' : 'Zet weer op slot' }}</button></form>
</div>
<div class="stats">
 <div class="stat"><b>{{ $open }}</b><span>nieuwe aanvragen</span></div>
 @foreach($counts as $l => $n)<div class="stat"><b>{{ $n }}</b><span>{{ $l }}</span></div>@endforeach
</div>
<div class="card">
 <h2>Wat wil je doen?</h2>
 <div class="quick">
  <a href="{{ route('admin.posts.create') }}"><b>Nieuw blogbericht</b><span>Schrijf een verhaal of tip</span></a>
  <a href="{{ route('admin.photos') }}"><b>Foto's toevoegen</b><span>Uploaden naar je portfolio</span></a>
  <a href="{{ route('admin.shoots.create') }}"><b>Nieuwe shoot of aanbieding</b><span>Met prijs en foto</span></a>
  <a href="{{ route('admin.texts') }}"><b>Teksten aanpassen</b><span>Elke pagina van je website</span></a>
  @if(config('site.documents_enabled'))
  <a href="{{ route('admin.documents.create', ['soort' => 'offerte']) }}"><b>Nieuwe offerte</b><span>Netjes, met je eigen gegevens</span></a>
  <a href="{{ route('admin.documents.create', ['soort' => 'factuur']) }}"><b>Nieuwe factuur</b><span>Afdrukken of opslaan als pdf</span></a>
  @endif
 </div>
</div>
<div class="card">
 <h2>Laatste aanvragen</h2>
 @forelse($latest as $i)
  <div class="row"><div class="t"><b>{{ $i->name }} @if(! $i->handled)<span class="pill new">nieuw</span>@endif</b><span>{{ $i->type === 'kennismaking' ? 'Kennismaking' : $i->shoot }} · {{ $i->created_at->translatedFormat('j M H:i') }} · {{ $i->email }}</span></div></div>
 @empty
  <p style="color:var(--muted)">Nog geen aanvragen. Zodra iemand het contactformulier invult, zie je het hier en krijg je een mail.</p>
 @endforelse
 @if($latest->count())<p><a href="{{ route('admin.inquiries') }}">Alle aanvragen bekijken</a></p>@endif
</div>
@endsection
