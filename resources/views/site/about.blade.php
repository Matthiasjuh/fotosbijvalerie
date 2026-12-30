@extends('site.layout')
@section('title', site('about_title'))
@section('content')
@include('site.hero', ['k' => 'about'])
<section class="band" style="padding-top:10px"><div class="wrap split">
 <figure class="me rv"><img src="{{ img(site('about_photo')) }}" alt="{{ site('about_caption') ?: 'Valerie' }}">@if(site('about_caption'))<figcaption>{{ site('about_caption') }}</figcaption>@endif</figure>
 <div class="rv">
  {!! paras(site('about_text')) !!}
  @php($facts = array_filter(array_map(fn ($l) => array_map('trim', explode('|', $l, 2)), preg_split('/\R/', trim(site('about_facts')))), fn ($f) => $f[0] !== ''))
  @if($facts)<div class="facts">@foreach($facts as $f)<div><b>{{ $f[0] }}</b>{{ $f[1] ?? '' }}</div>@endforeach</div>@endif
  <p class="sig">{{ site('about_sign') }}</p>
 </div>
</div></section>
@include('site.row', ['soft' => ''])

<section class="band soft"><div class="wrap">
 <div class="rv"><p class="script">zo werkt het</p><h2>{{ site('steps_title') }}</h2></div>
 @include('site.steps')
</div></section>

@include('site.meet-block')
@include('site.cta')
@endsection
