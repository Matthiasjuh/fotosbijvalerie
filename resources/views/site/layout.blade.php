<!DOCTYPE html>
<html lang="nl">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>@yield('title', "Foto's bij Valerie | Love-, zwangerschaps-, newborn- en gezinsfotografie")</title>
<meta name="description" content="@yield('description', 'Fotograaf voor loveshoots, zwangerschapsshoots, newborn-, gezins- en bruiloftsfotografie. '.site('region').'.')">
<meta property="og:title" content="@yield('title', "Foto's bij Valerie")">
<meta property="og:image" content="{{ url(img(site('hero_photo'))) }}">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,500;0,600;1,400;1,500&family=Jost:wght@300;400;500&family=Sacramento&display=swap" rel="stylesheet">
<link rel="stylesheet" href="{{ asset('css/site.css') }}?v={{ filemtime(public_path('css/site.css')) }}">
</head>
<body>
<header id="hd"><nav class="nav" aria-label="Hoofdmenu">
 <a class="logo" href="{{ route('home') }}">foto's bij Valerie</a>
 <button id="mt" aria-expanded="false" aria-controls="menu">Menu</button>
 <ul class="menu" id="menu">
  <li><a href="{{ route('home') }}#over-mij">Over mij</a></li>
  <li><a href="{{ route('home') }}#prijzen">Shoots &amp; prijzen</a></li>
  <li><a href="{{ route('home') }}#bruiloft">Bruiloft</a></li>
  <li><a href="{{ route('home') }}#portfolio">Portfolio</a></li>
  <li><a href="{{ route('blog') }}">Blog</a></li>
  <li><a class="btn" href="{{ route('home') }}#contact">Plan je shoot</a></li>
 </ul>
</nav></header>

<main id="top">@yield('content')</main>

<footer>
 <div class="fg">
  <div><a class="logo" href="{{ route('home') }}">foto's bij Valerie</a><p style="margin-top:12px;max-width:34ch">Love-, zwangerschaps-, newborn-, gezins- en bruiloftsfotografie, met liefde vastgelegd.</p></div>
  <div><h4>Shoots</h4>@foreach(\App\Models\Shoot::where('active', true)->orderBy('sort')->get() as $sh)<a href="{{ route('home') }}#prijzen">{{ $sh->name }}</a><br>@endforeach<a href="{{ route('home') }}#bruiloft">Bruiloft</a></div>
  <div><h4>Ontdek</h4><a href="{{ route('home') }}#over-mij">Over mij</a><br><a href="{{ route('home') }}#portfolio">Portfolio</a><br><a href="{{ route('blog') }}">Blog</a><br><a href="{{ route('terms') }}">Algemene voorwaarden</a></div>
  <div><h4>Contact</h4><a href="mailto:{{ site('email') }}">{{ site('email') }}</a><br>{{ site('phone') }}<br><a href="https://www.instagram.com/{{ site('instagram') }}/" rel="noopener">Instagram</a><br>{{ site('region') }}</div>
 </div>
 <small>© {{ date('Y') }} Foto's bij Valerie @if(site('kvk')) · KvK {{ site('kvk') }} @endif @if(site('btw')) · Btw {{ site('btw') }} @endif</small>
</footer>
<script src="{{ asset('js/site.js') }}?v={{ filemtime(public_path('js/site.js')) }}" defer></script>
</body>
</html>
