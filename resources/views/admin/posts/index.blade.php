@extends('admin.layout')
@section('title', 'Blog')
@section('content')
<div class="top"><div><h1>Blog</h1><p>Je verhalen en tips. Gepubliceerde berichten staan op de website.</p></div><a class="btn" href="{{ route('admin.posts.create') }}">+ Nieuw bericht</a></div>
<div class="list">
@forelse($posts as $p)
 <div class="row">
  @if($p->image)<img src="{{ img($p->image) }}" alt="">@endif
  <div class="t"><b>{{ $p->title }} @if(! $p->published)<span class="pill off">concept</span>@elseif($p->published_at && $p->published_at->isFuture())<span class="pill">gepland</span>@endif</b><span>{{ $p->category }} · {{ optional($p->published_at)->translatedFormat('j F Y') }}</span></div>
  <div class="acts">
   @if($p->published)<a class="btn sm line" href="{{ route('post', $p->slug) }}" target="_blank" rel="noopener">Bekijk</a>@endif
   <a class="btn sm line" href="{{ route('admin.posts.edit', $p) }}">Bewerken</a>
   <form method="post" action="{{ route('admin.posts.destroy', $p) }}" data-confirm="'{{ $p->title }}' verwijderen?">@csrf @method('DELETE')<button class="btn sm del">Verwijderen</button></form>
  </div>
 </div>
@empty
 <div class="card"><p>Nog geen berichten. <a href="{{ route('admin.posts.create') }}">Schrijf je eerste bericht.</a></p></div>
@endforelse
</div>
@endsection
