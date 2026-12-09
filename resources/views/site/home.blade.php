@extends('site.layout')
@section('body', 'is-home')
@section('content')
<section class="hero">
 <img src="{{ img(site('hero_photo')) }}" alt="Foto door {{ site('site_name') }}" fetchpriority="high">
</section>

<section class="intro rv">
 <h1>{{ site('site_name') }}</h1>
 {!! paras(site('intro_text'), 'lead') !!}
</section>

@if($shoots->count())
<section class="band" style="padding-top:0"><div class="wrap">
 <div class="tiles">
 @foreach($shoots as $s)
  <a class="tile rv" href="{{ route('shoots') }}#{{ \Illuminate\Support\Str::slug($s->name) }}">
   <div class="ph">@if($s->image)<img src="{{ img($s->image) }}" alt="{{ $s->name }}" loading="lazy">@endif</div>
   <span>{{ $s->name }}</span>
  </a>
 @endforeach
  <a class="tile rv" href="{{ route('wedding') }}">
   <div class="ph"><img src="{{ img(site('wedding_photo')) }}" alt="Bruiloft" loading="lazy"></div>
   <span>Bruiloft</span>
  </a>
 </div>
</div></section>
@endif

<section class="band soft"><div class="wrap split">
 <figure class="me rv"><img src="{{ img(site('about_photo')) }}" alt="Valerie" loading="lazy"><figcaption>Valerie</figcaption></figure>
 <div class="rv">
  <p class="kicker">Over mij</p>
  <h2>{{ site('about_title') }}</h2>
  {!! paras(\Illuminate\Support\Str::limit(site('about_text'), 420)) !!}
  <a class="link" href="{{ route('about') }}">Lees meer over mij</a>
 </div>
</div></section>

@if($photos->count())
<section class="band"><div class="wrap">
 <div class="head rv"><div><p class="kicker">Portfolio</p><h2>Een kijkje in mijn werk</h2></div><a class="link" href="{{ route('portfolio') }}">Bekijk alles</a></div>
 <div class="mini">@foreach($photos as $p)<a href="{{ route('portfolio') }}" class="rv"><img src="{{ img($p->path) }}" alt="{{ $p->alt }}" loading="lazy"></a>@endforeach</div>
</div></section>
@endif

@if($posts->count())
<section class="band soft"><div class="wrap">
 <div class="head rv"><div><p class="kicker">Blog</p><h2>Verhalen en tips</h2></div><a class="link" href="{{ route('blog') }}">Alle berichten</a></div>
 <div class="posts">@foreach($posts as $p) @include('site.card', ['p' => $p]) @endforeach</div>
</div></section>
@endif

@include('site.cta')
@endsection
