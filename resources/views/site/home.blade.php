@extends('site.layout')
@section('body', 'is-home')
@section('content')
<section class="hero">
 <img src="{{ img(site('hero_photo')) }}" alt="Foto door {{ site('site_name') }}" fetchpriority="high">
</section>

<section class="intro rv">
 @if(site('home_script'))<p class="script">{{ site('home_script') }}</p>@endif
 <h1>{{ site('site_name') }}</h1>
 {!! paras(site('intro_text'), 'lead') !!}
 <span class="orn" aria-hidden="true"></span>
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
   <div class="ph"><img src="{{ img(site('wedding_photo')) }}" alt="{{ site('wedding_title') }}" loading="lazy"></div>
   <span>{{ site('wedding_title') }}</span>
  </a>
 </div>
</div></section>
@endif

<section class="band soft"><div class="wrap split">
 <figure class="me rv"><img src="{{ img(site('about_photo')) }}" alt="{{ site('about_caption') ?: 'Valerie' }}" loading="lazy">@if(site('about_caption'))<figcaption>{{ site('about_caption') }}</figcaption>@endif</figure>
 <div class="rv">
  @if(site('about_script'))<p class="script">{{ site('about_script') }}</p>@endif
  <h2>{{ site('about_title') }}</h2>
  {!! paras(\Illuminate\Support\Str::limit(site('about_text'), 420)) !!}
  <a class="link" href="{{ route('about') }}">Lees meer over mij</a>
 </div>
</div></section>

@if($photos->count())
<section class="band"><div class="wrap">
 <div class="head rv"><div><p class="script">portfolio</p><h2>{{ site('home_portfolio_title') }}</h2></div><a class="link" href="{{ route('portfolio') }}">Bekijk alles</a></div>
 <div class="mini">@foreach($photos as $p)<a href="{{ route('portfolio') }}" class="rv"><img src="{{ img($p->path) }}" alt="{{ $p->alt }}" loading="lazy"></a>@endforeach</div>
</div></section>
@endif

@include('site.meet-block', ['soft' => 'soft'])

@if($posts->count())
<section class="band"><div class="wrap">
 <div class="head rv"><div><p class="script">blog</p><h2>{{ site('home_blog_title') }}</h2></div><a class="link" href="{{ route('blog') }}">Alle berichten</a></div>
 <div class="posts">@foreach($posts as $p) @include('site.card', ['p' => $p]) @endforeach</div>
</div></section>
@endif

@include('site.cta')
@endsection
