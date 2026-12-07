@extends('admin.layout')
@section('title', "Foto's")
@section('content')
<div class="top"><div><h1>Foto's</h1><p>Foto's voor je portfolio en de fotostrook op de homepage.</p></div></div>
<form method="post" enctype="multipart/form-data" class="card">
 @csrf
 <h2>Foto's toevoegen</h2>
 <div class="grid2">
  <label>Kies foto's <small>Je kunt er meerdere tegelijk kiezen. Grote foto's worden automatisch verkleind.</small><input type="file" name="files[]" accept="image/*" multiple required></label>
  <label>Soort shoot<select name="category">@foreach(config('site.categories') as $c)<option>{{ $c }}</option>@endforeach</select></label>
 </div>
 <button class="btn">Uploaden</button>
</form>
<p style="display:flex;gap:8px;flex-wrap:wrap"><a class="btn sm {{ $cat ? 'line' : '' }}" href="{{ route('admin.photos') }}">Alles</a>@foreach(config('site.categories') as $c)<a class="btn sm {{ $cat === $c ? '' : 'line' }}" href="{{ route('admin.photos', ['categorie' => $c]) }}">{{ $c }}</a>@endforeach</p>
<div class="photos">
@foreach($photos as $p)
 <div class="ph">
  <img src="{{ img($p->path) }}" alt="{{ $p->alt }}" loading="lazy">
  <form method="post" action="{{ route('admin.photos.update', $p) }}">
   @csrf @method('PUT')
   <label>Soort<select name="category">@foreach(config('site.categories') as $c)<option @selected($p->category === $c)>{{ $c }}</option>@endforeach</select></label>
   <label>Beschrijving <input name="alt" value="{{ $p->alt }}"></label>
   <label>Volgorde <input type="number" name="sort" value="{{ $p->sort }}" min="0"></label>
   <label class="check"><input type="checkbox" name="in_portfolio" value="1" @checked($p->in_portfolio)> In portfolio</label>
   <label class="check"><input type="checkbox" name="in_strip" value="1" @checked($p->in_strip)> In fotostrook</label>
   <button class="btn sm">Opslaan</button>
  </form>
  <form method="post" action="{{ route('admin.photos.destroy', $p) }}" data-confirm="Deze foto verwijderen?" style="padding:0 10px 10px">@csrf @method('DELETE')<button class="btn sm del" style="width:100%">Verwijderen</button></form>
 </div>
@endforeach
</div>
@endsection
