@extends('site.layout')
@section('title', 'Bruiloft')
@section('content')
<section class="page-hero"><p class="kicker">Jullie grote dag</p><h1>{{ site('wedding_title') }}</h1></section>
<section class="band" style="padding-top:10px"><div class="wrap split">
 <figure class="me rv"><img src="{{ img(site('wedding_photo')) }}" alt="Bruiloft"></figure>
 <div class="rv">
  {!! paras(site('wedding_text')) !!}
  <a class="btn" href="{{ route('contact.show', ['shoot' => 'Bruiloft']) }}">{{ site('wedding_button') }}</a>
 </div>
</div></section>
@if($photos->count())
<section class="band soft"><div class="wrap"><div class="mini">@foreach($photos as $p)<img class="rv" src="{{ img($p->path) }}" alt="{{ $p->alt }}" loading="lazy">@endforeach</div></div></section>
@endif
@include('site.cta')
@endsection
