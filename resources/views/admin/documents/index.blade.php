@extends('admin.layout')
@section('title', 'Facturen en offertes')
@section('content')
<div class="top">
 <div><h1>Facturen en offertes</h1><p>Maak een offerte of factuur, druk hem af of sla hem op als pdf, en houd bij wat betaald is.</p></div>
 <div style="display:flex;gap:8px;flex-wrap:wrap">
  <a class="btn" href="{{ route('admin.documents.create', ['soort' => 'factuur']) }}">Nieuwe factuur</a>
  <a class="btn line" href="{{ route('admin.documents.create', ['soort' => 'offerte']) }}">Nieuwe offerte</a>
 </div>
</div>
<div class="stats">
 <div class="stat"><b>{{ $openCount }}</b><span>facturen nog niet betaald</span></div>
 <div class="stat"><b style="font-size:30px">{{ \App\Models\Document::money($openTotal) }}</b><span>nog te ontvangen</span></div>
 <div class="stat"><b style="font-size:30px">{{ \App\Models\Document::money($paidYear) }}</b><span>betaald in {{ now()->year }}</span></div>
</div>
<div class="tabs">
 <a href="{{ route('admin.documents.index', ['soort' => 'factuur']) }}" class="{{ $type === 'factuur' ? 'on' : '' }}">Facturen</a>
 <a href="{{ route('admin.documents.index', ['soort' => 'offerte']) }}" class="{{ $type === 'offerte' ? 'on' : '' }}">Offertes</a>
</div>
<div class="list">
@forelse($docs as $d)
 <a class="row doc" href="{{ route('admin.documents.show', $d) }}">
  <div class="t"><b>{{ $d->number }} · {{ $d->customer_name }}</b><span>{{ $d->date->translatedFormat('j F Y') }} @if($d->lines) · {{ $d->lines[0]['description'] }} @endif</span></div>
  <span class="amt">{{ \App\Models\Document::money($d->total()) }}</span>
  <span class="pill st-{{ $d->status }} {{ $d->isOverdue() ? 'late' : '' }}">{{ $d->isOverdue() ? 'Te laat' : $d->statusLabel() }}</span>
 </a>
@empty
 <div class="card"><p>Nog geen {{ $type === 'factuur' ? 'facturen' : 'offertes' }}. Tip: bij een aanvraag kun je met één klik een offerte maken met de gegevens van de klant erin.</p></div>
@endforelse
</div>
<p style="display:flex;gap:8px">@if($docs->previousPageUrl())<a class="btn sm line" href="{{ $docs->previousPageUrl() }}">Nieuwere</a>@endif @if($docs->nextPageUrl())<a class="btn sm line" href="{{ $docs->nextPageUrl() }}">Oudere</a>@endif</p>
@endsection
