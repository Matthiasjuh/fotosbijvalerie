@extends('admin.layout')
@section('title', $shoot->exists ? $shoot->name : 'Nieuwe shoot')
@section('content')
<div class="top"><div><h1>{{ $shoot->exists ? $shoot->name : 'Nieuwe shoot' }}</h1><p><a href="{{ route('admin.shoots.index') }}">← Terug naar alle shoots</a></p></div></div>
<form method="post" enctype="multipart/form-data" action="{{ $shoot->exists ? route('admin.shoots.update', $shoot) : route('admin.shoots.store') }}" class="card">
 @csrf @if($shoot->exists) @method('PUT') @endif
 <div class="grid2">
  <label>Naam<input name="name" value="{{ old('name', $shoot->name) }}" required placeholder="Bijvoorbeeld Kerstshoot"></label>
  <label>Prijs <small>Precies zoals hij op de site moet staan</small><input name="price" value="{{ old('price', $shoot->price) }}" required placeholder="€225,-"></label>
 </div>
 <label>Wat zit erbij? <small>Eén punt per regel</small><textarea name="features" rows="6">{{ old('features', $shoot->features) }}</textarea></label>
 <label>Extra opmerking <small>Komt in een zacht blokje onderaan, bijvoorbeeld een korting. Mag leeg.</small><textarea name="note" rows="3">{{ old('note', $shoot->note) }}</textarea></label>
 <div class="grid2">
  <label>Foto<div class="current"><img id="pv" src="{{ img($shoot->image) }}" alt="" @if(! $shoot->image) hidden @endif><input type="file" name="image_file" accept="image/*" data-preview="pv"></div></label>
  <label>Volgorde <small>Lager getal = eerder op de pagina</small><input type="number" name="sort" value="{{ old('sort', $shoot->sort) }}" min="0"></label>
 </div>
 <label class="check"><input type="checkbox" name="active" value="1" @checked(old('active', $shoot->active))> Zichtbaar op de website</label>
 <div class="bar"><button class="btn">Opslaan</button><a class="btn line" href="{{ route('admin.shoots.index') }}">Annuleren</a></div>
</form>
@endsection
