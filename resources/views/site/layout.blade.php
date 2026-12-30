@php($name = site('site_name'))
<!DOCTYPE html>
<html lang="nl">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>@hasSection('title')@yield('title') | {{ $name }}@else{{ $name }} | Love-, zwangerschaps-, newborn- en gezinsfotografie @endif</title>
<meta name="description" content="@yield('description', 'Fotograaf voor loveshoots, zwangerschapsshoots, newborn-, gezins- en bruiloftsfotografie. '.site('region').'.')">
<meta property="og:title" content="@yield('title', $name)">
<meta property="og:image" content="{{ url(img(site('hero_photo'))) }}">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="{{ \App\Support\Theme::fontsUrl() }}" rel="stylesheet">
<link rel="stylesheet" href="{{ asset('css/site.css') }}?v={{ filemtime(public_path('css/site.css')) }}">
@if($themeCss = \App\Support\Theme::css())<style>{!! $themeCss !!}</style>@endif
</head>
<body class="@yield('body') {{ \App\Support\Theme::noScript() ? 'no-script' : '' }}">
@if(auth()->check() && \App\Support\SiteLock::on())<div style="background:#4a3732;color:#fff;font:14px/1.4 system-ui,sans-serif;padding:8px 14px;text-align:center">Je site staat op slot: alleen jij ziet dit omdat je bent ingelogd. <a href="{{ route('admin.dashboard') }}" style="color:#f1e2d6">Slot eraf halen</a></div>@endif
@php($nav = [
    ['home', 'Home'], ['about', 'Over mij'], ['portfolio', 'Portfolio'], ['blog', 'Blog'],
    ['wedding', 'Trouwen'], ['shoots', 'Aanbod'], ['contact.show', 'Contact'],
])
<header id="hd">
 <div class="bar">
  <button id="mt" type="button" aria-expanded="false" aria-controls="menu" aria-label="Menu openen"><span></span><span></span><span></span></button>
  <a class="logo" href="{{ route('home') }}" aria-label="{{ $name }}, naar de homepage">
   @if(site('logo'))<img src="{{ img(site('logo')) }}" alt="{{ $name }}">@else{{ $name }}@endif
  </a>
  <a class="book" href="{{ route('contact.show') }}">{{ site('book_button') }}</a>
 </div>
</header>
<nav id="menu" class="menu" aria-label="Hoofdmenu" hidden>
 <ul>
  @foreach($nav as [$r, $label])
  <li><a href="{{ route($r) }}" @if(request()->routeIs($r) || ($r === 'blog' && request()->routeIs('post'))) aria-current="page" @endif>{{ $label }}</a></li>
  @endforeach
 </ul>
 <p class="menu-meet"><a href="{{ route('meet') }}">{{ site('meet_button') }}</a></p>
 <p class="menu-foot"><a href="mailto:{{ site('email') }}">{{ site('email') }}</a> · <a href="https://www.instagram.com/{{ site('instagram') }}/" rel="noopener">Instagram</a></p>
</nav>

<main>@yield('content')</main>

<footer>
 <div class="fg">
  <div><a class="logo" href="{{ route('home') }}">@if(site('logo'))<img src="{{ img(site('logo')) }}" alt="{{ $name }}">@else{{ $name }}@endif</a><p>{{ site('footer_text') }}</p><p><a class="link" href="{{ route('meet') }}">{{ site('meet_button') }}</a></p></div>
  <div><h4>Pagina's</h4>@foreach($nav as [$r, $label])<a href="{{ route($r) }}">{{ $label }}</a><br>@endforeach</div>
  <div><h4>Contact</h4><a href="mailto:{{ site('email') }}">{{ site('email') }}</a><br>{{ site('phone') }}<br><a href="https://www.instagram.com/{{ site('instagram') }}/" rel="noopener">{{ '@'.site('instagram') }}</a>@if(site('address'))<br>{!! nl2br(e(site('address'))) !!}@endif<br>{{ site('region') }}</div>
 </div>
 <small>© {{ date('Y') }} {{ $name }} @if(site('kvk')) · KvK {{ site('kvk') }} @endif @if(site('btw')) · Btw {{ site('btw') }} @endif · <a href="{{ route('terms') }}">Algemene voorwaarden</a></small>
</footer>
<script src="{{ asset('js/site.js') }}?v={{ filemtime(public_path('js/site.js')) }}" defer></script>
</body>
</html>
