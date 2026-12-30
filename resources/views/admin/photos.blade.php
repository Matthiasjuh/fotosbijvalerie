@extends('admin.layout')
@section('title', "Foto's")
@section('content')
@php($pages = config('site.photo_pages'))
<div class="top"><div><h1>Foto's</h1><p>Upload foto's en kies waar ze komen: in je portfolio en/of in een fotorij op een pagina. De grote vaste foto's per pagina kies je bij <a href="{{ route('admin.texts') }}">Pagina's en teksten</a>.</p></div></div>
<form method="post" enctype="multipart/form-data" class="card">
 @csrf
 <h2>Foto's toevoegen</h2>
 <div class="grid2">
  <label>Kies foto's <small>Je kunt er meerdere tegelijk kiezen. Grote foto's worden automatisch verkleind.</small><input type="file" name="files[]" accept="image/*" multiple required></label>
  <label>Soort shoot<select name="category">@foreach(config('site.categories') as $c)<option>{{ $c }}</option>@endforeach</select></label>
 </div>
 <fieldset class="where"><legend>Laat zien op</legend>
  <input type="hidden" name="in_portfolio" value="0">
  <label class="check"><input type="checkbox" name="in_portfolio" value="1" checked> Portfolio</label>
  @foreach($pages as $k => $l)<label class="check"><input type="checkbox" name="pages[]" value="{{ $k }}"> {{ $l }}</label>@endforeach
 </fieldset>
 <button class="btn">Uploaden</button>
</form>
<p class="filt"><a class="btn sm {{ $cat ? 'line' : '' }}" href="{{ route('admin.photos') }}">Alles</a>@foreach(config('site.categories') as $c)<a class="btn sm {{ $cat === $c ? '' : 'line' }}" href="{{ route('admin.photos', ['categorie' => $c]) }}">{{ $c }}</a>@endforeach</p>
<p class="filt"><span>Per pagina:</span>@foreach($pages as $k => $l)<a class="btn sm {{ $cat === $k ? '' : 'line' }}" href="{{ route('admin.photos', ['categorie' => $k]) }}">{{ $l }}</a>@endforeach</p>
<div class="photos">
@forelse($photos as $p)
 <div class="ph">
  <img src="{{ img($p->path) }}" alt="{{ $p->alt }}" loading="lazy">
  <form method="post" action="{{ route('admin.photos.update', $p) }}">
   @csrf @method('PUT')
   <label>Soort<select name="category">@foreach(config('site.categories') as $c)<option @selected($p->category === $c)>{{ $c }}</option>@endforeach</select></label>
   <label>Beschrijving <input name="alt" value="{{ $p->alt }}"></label>
   <label>Volgorde <input type="number" name="sort" value="{{ $p->sort }}" min="0"></label>
   <details class="where" @if($p->pages) open @endif><summary>Laat zien op</summary>
    <label class="check"><input type="checkbox" name="in_portfolio" value="1" @checked($p->in_portfolio)> Portfolio</label>
    @foreach($pages as $k => $l)<label class="check"><input type="checkbox" name="pages[]" value="{{ $k }}" @checked(in_array($k, $p->pages ?? [], true))> {{ $l }}</label>@endforeach
   </details>
   <button class="btn sm">Opslaan</button>
  </form>
  <form method="post" action="{{ route('admin.photos.destroy', $p) }}" data-confirm="Deze foto verwijderen?" style="padding:0 10px 10px">@csrf @method('DELETE')<button class="btn sm del" style="width:100%">Verwijderen</button></form>
 </div>
@empty
 <div class="card"><p>Hier staan nog geen foto's.</p></div>
@endforelse
</div>
@endsection
