@extends('site.layout')
@section('title', site('blog_title'))
@section('content')
@include('site.hero', ['k' => 'blog'])
<section class="band" style="padding-top:20px"><div class="wrap">
 @if($posts->count())
 <div class="posts">@foreach($posts as $p) @include('site.card', ['p' => $p]) @endforeach</div>
 <div class="pager">@if($posts->previousPageUrl())<a class="btn line" href="{{ $posts->previousPageUrl() }}">Nieuwere berichten</a>@endif @if($posts->nextPageUrl())<a class="btn line" href="{{ $posts->nextPageUrl() }}">Oudere berichten</a>@endif</div>
 @else
 <p class="lead" style="text-align:center;margin:auto">Er staan nog geen berichten online. Kom snel terug!</p>
 @endif
</div></section>
@endsection
