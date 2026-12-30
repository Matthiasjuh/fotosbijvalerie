@extends('admin.layout')
@section('title', 'Overzicht')
@section('content')
<div class="top"><div><h1>Hoi Valerie!</h1><p>Hier pas je alles op je website zelf aan. Wijzigingen staan meteen online.</p></div><a class="btn line" href="{{ route('home') }}" target="_blank" rel="noopener">Bekijk website ↗</a></div>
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
