@extends('admin.layout')
@section('title', 'Aanvragen')
@section('content')
<div class="top"><div><h1>Aanvragen</h1><p>Alles wat via het contactformulier binnenkomt. Je krijgt ook een mail op {{ site('email') }}.</p></div></div>
@forelse($inquiries as $i)
 <div class="inq {{ $i->handled ? 'done' : '' }}">
  <header>
   <div><b>{{ $i->name }}</b> @if(! $i->handled)<span class="pill new">nieuw</span>@endif<br><span style="color:var(--muted);font-size:14px">{{ $i->created_at->translatedFormat('l j F Y, H:i') }}</span></div>
   <div style="display:flex;gap:8px;flex-wrap:wrap">
    <a class="btn sm" href="mailto:{{ $i->email }}?subject={{ rawurlencode('Je aanvraag voor een '.($i->shoot ?: 'fotoshoot')) }}">Beantwoorden</a>
    <form method="post" action="{{ route('admin.inquiries.toggle', $i) }}">@csrf<button class="btn sm line">{{ $i->handled ? 'Terug naar nieuw' : 'Afgehandeld' }}</button></form>
    <form method="post" action="{{ route('admin.inquiries.destroy', $i) }}" data-confirm="Aanvraag van {{ $i->name }} verwijderen?">@csrf @method('DELETE')<button class="btn sm del">Verwijderen</button></form>
   </div>
  </header>
  <p>{{ $i->message ?: '(geen bericht)' }}</p>
  <span class="pill">{{ $i->shoot }}</span> @if($i->period)<span class="pill">{{ $i->period }}</span>@endif
  <span style="font-size:14px;color:var(--muted);margin-left:6px">{{ $i->email }} @if($i->phone) · {{ $i->phone }} @endif</span>
 </div>
@empty
 <div class="card"><p>Nog geen aanvragen.</p></div>
@endforelse
<p style="display:flex;gap:8px">@if($inquiries->previousPageUrl())<a class="btn sm line" href="{{ $inquiries->previousPageUrl() }}">Nieuwere</a>@endif @if($inquiries->nextPageUrl())<a class="btn sm line" href="{{ $inquiries->nextPageUrl() }}">Oudere</a>@endif</p>
@endsection
