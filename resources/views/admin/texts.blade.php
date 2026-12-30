@extends('admin.layout')
@section('title', "Pagina's en teksten")
@section('content')
<div class="top"><div><h1>Pagina's en teksten</h1><p>Alle teksten en vaste foto's van je website, per pagina. Een sierwoord is het kleine sierlijke woordje boven een titel; laat je het leeg, dan staat er niets.</p></div></div>
<nav class="jump" aria-label="Spring naar pagina">@foreach(array_keys(config('site.groups')) as $g)<a href="#{{ \Illuminate\Support\Str::slug($g) }}">{{ $g }}</a>@endforeach</nav>
<form method="post" enctype="multipart/form-data">
 @csrf
 @foreach(config('site.groups') as $group => $fields)
 <div class="card" id="{{ \Illuminate\Support\Str::slug($group) }}">
  <h2>{{ $group }}</h2>
  @foreach($fields as $key => [$label, $type])
   @if($type === 'line')
    <label>{{ $label }}<input name="{{ $key }}" value="{{ old($key, site($key)) }}"></label>
   @elseif($type === 'text')
    <label>{{ $label }}<textarea name="{{ $key }}" rows="4">{{ old($key, site($key)) }}</textarea></label>
   @elseif(str_starts_with($type, 'select:'))
    <label>{{ $label }}<select name="{{ $key }}">
     @foreach(explode('|', substr($type, 7)) as $opt)<option value="{{ $opt }}" @selected(site($key) === $opt)>{{ ['kor' => 'Geen btw (kleineondernemersregeling)', '21' => '21% btw (zit in je prijzen)'][$opt] ?? $opt }}</option>@endforeach
    </select></label>
   @else
    <label style="margin-bottom:4px">{{ $label }} <small>Kies een foto uit je foto's, of upload een nieuwe.</small></label>
    <div class="current"><img src="{{ site($key) ? img(site($key)) : '' }}" alt="{{ site($key) ? 'Huidige foto' : 'Nog geen foto' }}" id="pv_{{ $key }}" @if(! site($key)) hidden @endif><input type="file" name="upload_{{ $key }}" accept="image/*" data-preview="pv_{{ $key }}"></div>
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
