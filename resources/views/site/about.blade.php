@extends('site.layout')
@section('title', 'Over mij')
@section('content')
<section class="page-hero"><p class="kicker">Over mij</p><h1>{{ site('about_title') }}</h1></section>
<section class="band" style="padding-top:10px"><div class="wrap split">
 <figure class="me rv"><img src="{{ img(site('about_photo')) }}" alt="Valerie"><figcaption>Valerie</figcaption></figure>
 <div class="rv">
  {!! paras(site('about_text')) !!}
  <div class="facts"><div><b>50+</b>foto's per shoot</div><div><b>4 weken</b>en je foto's staan online</div><div><b>1 uur</b>reisafstand vanaf 3247 BN</div></div>
  <p class="sig">{{ site('about_sign') }}</p>
 </div>
</div></section>

<section class="band soft"><div class="wrap">
 <div class="rv"><p class="kicker">Zo werkt het</p><h2>Van eerste berichtje tot jullie foto's</h2></div>
 @include('site.steps')
</div></section>

@include('site.cta')
@endsection
