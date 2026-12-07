@extends('site.layout')
@section('title', $post->title." | Foto's bij Valerie")
@section('description', $post->excerpt)
@section('content')
<section class="page-hero"><span class="hand">{{ $post->category ?: 'blog' }}</span><h1>{{ $post->title }}</h1><p class="meta">{{ optional($post->published_at)->translatedFormat('j F Y') }}</p></section>
<article class="band" style="padding-top:10px"><div class="article">
 @if($post->image)<div class="cover"><img src="{{ img($post->image) }}" alt=""></div>@endif
 <div class="prose">{!! $post->html() !!}</div>
 <p class="sig" style="margin-top:30px">{{ site('about_sign') }}</p>
 <p><a class="btn" href="{{ route('home') }}#contact">Plan je eigen shoot</a></p>
</div></article>
@if($more->count())
<section class="band linen"><div class="wrap"><div class="head"><div><span class="hand">lees ook</span><h2>Meer verhalen</h2></div></div>
 <div class="posts">@foreach($more as $p) @include('site.card', ['p' => $p]) @endforeach</div></div></section>
@endif
@endsection
