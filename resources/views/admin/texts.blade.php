@extends('admin.layout')
@section('title', 'Teksten')
@section('content')
<div class="top"><div><h1>Teksten</h1><p>Pas de teksten en vaste foto's van je homepage aan.</p></div></div>
<form method="post" enctype="multipart/form-data">
 @csrf
 @foreach(config('site.groups') as $group => $fields)
 <div class="card">
  <h2>{{ $group }}</h2>
  @foreach($fields as $key => [$label, $type])
   @if($type === 'line')
    <label>{{ $label }}<input name="{{ $key }}" value="{{ old($key, site($key)) }}"></label>
   @elseif($type === 'text')
    <label>{{ $label }}<textarea name="{{ $key }}" rows="5">{{ old($key, site($key)) }}</textarea></label>
   @else
    <label style="margin-bottom:4px">{{ $label }} <small>Kies een foto uit je foto's, of upload een nieuwe.</small></label>
    <div class="current"><img src="{{ site($key) ? img(site($key)) : '' }}" alt="{{ site($key) ? 'Huidige foto' : 'Nog geen foto' }}" id="pv_{{ $key }}"><input type="file" name="upload_{{ $key }}" accept="image/*" data-preview="pv_{{ $key }}"></div>
    <details><summary style="cursor:pointer;margin-bottom:6px">Kies uit je foto's</summary>
     <div class="pick">@foreach($photos as $p)<label><input type="radio" name="{{ $key }}" value="{{ $p->path }}" @checked(site($key) === $p->path)><img src="{{ img($p->path) }}" alt="{{ $p->alt }}" loading="lazy"></label>@endforeach</div>
    </details>
   @endif
  @endforeach
 </div>
 @endforeach
 <div class="bar"><button class="btn">Opslaan</button><a class="btn line" href="{{ route('home') }}" target="_blank" rel="noopener">Bekijk website ↗</a></div>
</form>
@endsection
