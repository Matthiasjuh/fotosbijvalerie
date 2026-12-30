@extends('admin.layout')
@section('title', $settingsPage ? 'Instellingen' : "Pagina's en teksten")
@section('content')
@php($groups = collect(config('site.groups'))->filter(fn ($f, $g) => $settingsPage === in_array($g, config('site.settings_groups'), true) && ($g !== 'Facturen en offertes' || config('site.documents_enabled'))))
@if($settingsPage)
<div class="top"><div><h1>Instellingen</h1><p>Je contactgegevens, adres, letters en kleuren. Ze komen meteen terug op je website (contactpagina en onderaan elke pagina).</p></div></div>
@else
<div class="top"><div><h1>Pagina's en teksten</h1><p>Alle teksten en vaste foto's van je website, per pagina. Een sierwoord is het kleine sierlijke woordje boven een titel; laat je het leeg, dan staat er niets. Je gegevens, letters en kleuren staan bij <a href="{{ route('admin.settings') }}">Instellingen</a>.</p></div></div>
@endif
<nav class="jump" aria-label="Spring naar pagina">@foreach($groups->keys() as $g)<a href="#{{ \Illuminate\Support\Str::slug($g) }}">{{ $g }}</a>@endforeach</nav>
<form method="post" enctype="multipart/form-data">
 @csrf
 @foreach($groups as $group => $fields)
 <div class="card" id="{{ \Illuminate\Support\Str::slug($group) }}">
  <h2>{{ $group }}</h2>
  @if($group === 'Uitstraling')
   <p class="help">Kies je letters en kleuren. Wat je opslaat staat meteen op je website; gaat het niet zoals je wilt, dan zet de knop hieronder alles terug naar de huidige stijl.</p>
   <div class="themeprev" style="{{ str_replace([':root{', '}'], '', \App\Support\Theme::css()) }}"><link href="{{ \App\Support\Theme::fontsUrl() }}" rel="stylesheet"><span class="s">welkom</span><b>Valerie fotografie</b><p>Zo ziet een stukje tekst op je website eruit.</p><i>Knop</i></div>
  @endif
  @foreach($fields as $key => [$label, $type])
   @if($type === 'line')
    <label>{{ $label }}<input name="{{ $key }}" value="{{ old($key, site($key)) }}"></label>
   @elseif($type === 'text')
    <label>{{ $label }}<textarea name="{{ $key }}" rows="4">{{ old($key, site($key)) }}</textarea></label>
   @elseif($type === 'select')
    <label>{{ $label }}<select name="{{ $key }}">
     @foreach(config("site.options.$key") as $opt => $o)<option value="{{ $opt }}" @selected(site($key) === (string) $opt) @if(is_array($o) && $o[1]) style="font-family:{{ $o[1] }};font-size:18px" @endif>{{ is_array($o) ? $o[0] : $o }}</option>@endforeach
    </select></label>
   @elseif($type === 'color')
    <label class="colorf"><input type="color" name="{{ $key }}" value="{{ old($key, site($key)) }}"> {{ $label }}</label>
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
 <div class="bar"><button class="btn">Opslaan</button> @if($settingsPage)<button class="btn line" name="reset_theme" value="1" type="submit" data-confirm-btn="Letters en kleuren terugzetten naar de huidige stijl?">Uitstraling terug naar standaard</button>@endif<a class="btn line" href="{{ route('home') }}" target="_blank" rel="noopener">Bekijk website ↗</a></div>
</form>
@endsection
