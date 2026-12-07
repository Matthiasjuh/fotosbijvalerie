@extends('admin.layout')
@section('title', 'Shoots & prijzen')
@section('content')
<div class="top"><div><h1>Shoots &amp; prijzen</h1><p>Je shoots en aanbiedingen, in de volgorde waarin ze op de website staan.</p></div><a class="btn" href="{{ route('admin.shoots.create') }}">+ Nieuwe shoot</a></div>
<div class="list">
@foreach($shoots as $s)
 <div class="row">
  @if($s->image)<img src="{{ img($s->image) }}" alt="">@endif
  <div class="t"><b>{{ $s->name }} @if(! $s->active)<span class="pill off">verborgen</span>@endif</b><span>{{ $s->price }} · {{ count($s->featureList()) }} punten · volgorde {{ $s->sort }}</span></div>
  <div class="acts">
   <a class="btn sm line" href="{{ route('admin.shoots.edit', $s) }}">Bewerken</a>
   <form method="post" action="{{ route('admin.shoots.destroy', $s) }}" data-confirm="'{{ $s->name }}' verwijderen?">@csrf @method('DELETE')<button class="btn sm del">Verwijderen</button></form>
  </div>
 </div>
@endforeach
</div>
@endsection
