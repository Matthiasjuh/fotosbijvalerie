@extends('site.layout')
@section('title', 'Fotoshoots & prijzen')
@section('content')
<section class="page-hero"><p class="kicker">Fotoshoots &amp; prijzen</p><h1>{{ site('shoots_title') }}</h1><p class="lead">{{ site('shoots_intro') }}</p></section>

<section class="band" style="padding-top:10px"><div class="wrap">
 @foreach($shoots as $s)
 <article class="shoot rv" id="{{ \Illuminate\Support\Str::slug($s->name) }}">
  <div class="ph">@if($s->image)<img src="{{ img($s->image) }}" alt="{{ $s->name }}" loading="lazy">@endif</div>
  <div class="in">
   <h2>{{ $s->name }}</h2>
   <div class="price">{{ $s->price }}</div>
   <ul>@foreach($s->featureList() as $f)<li>{{ $f }}</li>@endforeach</ul>
   @if($s->note)<p class="note">{{ $s->note }}</p>@endif
   <a class="btn" href="{{ route('contact.show', ['shoot' => $s->name]) }}">Boek deze shoot</a>
  </div>
 </article>
 @endforeach
 <article class="shoot rv" id="bruiloft">
  <div class="ph"><img src="{{ img(site('wedding_photo')) }}" alt="Bruiloft" loading="lazy"></div>
  <div class="in">
   <h2>{{ site('wedding_title') }}</h2>
   <div class="price small">Prijs op aanvraag</div>
   {!! paras(preg_split('/\R{2,}/', trim(site('wedding_text')))[0]) !!}
   <a class="btn line" href="{{ route('wedding') }}">Meer over bruiloften</a>
  </div>
 </article>
</div></section>

<section class="band soft"><div class="wrap">
 <div class="rv"><p class="kicker">Zo werkt het</p><h2>Van eerste berichtje tot jullie foto's</h2></div>
 @include('site.steps')
</div></section>

@include('site.cta')
@endsection
