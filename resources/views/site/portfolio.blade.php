@extends('site.layout')
@section('title', 'Portfolio')
@section('content')
<section class="page-hero"><p class="kicker">Portfolio</p><h1>Een kijkje in mijn werk</h1></section>
<section class="band" style="padding-top:10px"><div class="wrap">
 @if($photos->count())
 <div class="filters" id="filters" role="group" aria-label="Filter portfolio">
  <button type="button" aria-pressed="true" data-c="Alles">Alles</button>
  @foreach(config('site.categories') as $c) @if($photos->contains('category', $c))<button type="button" aria-pressed="false" data-c="{{ $c }}">{{ $c }}</button>@endif @endforeach
 </div>
 <div class="grid" id="grid">
  @foreach($photos as $p)<button type="button" data-c="{{ $p->category }}" data-src="{{ img($p->path) }}" aria-label="Vergroot foto: {{ $p->category }}"><img src="{{ img($p->path) }}" alt="{{ $p->alt }}" loading="lazy"></button>@endforeach
 </div>
 <dialog id="lb"><button class="x" aria-label="Sluiten">×</button><img id="lbi" alt=""></dialog>
 @else
 <p class="lead" style="text-align:center;margin:auto">Hier komen binnenkort mijn foto's.</p>
 @endif
</div></section>
@include('site.cta')
@endsection
