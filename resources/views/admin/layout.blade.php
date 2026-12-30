<!DOCTYPE html>
<html lang="nl">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex">
<title>@yield('title', 'Beheer') · {{ site('site_name') }}</title>
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@500&family=Jost:wght@400;500&family=Allura&display=swap" rel="stylesheet">
<link rel="stylesheet" href="{{ asset('css/admin.css') }}?v={{ filemtime(public_path('css/admin.css')) }}">
</head>
<body>
@php($open = \App\Models\Inquiry::where('handled', false)->count())
<div id="mnav"><a class="logo" href="{{ route('admin.dashboard') }}">beheer</a><button type="button" onclick="document.querySelector('aside').classList.toggle('open')">Menu</button></div>
<div class="app">
 <aside>
  <a class="logo" href="{{ route('admin.dashboard') }}">{{ site('site_name') }}</a>
  @foreach([
    ['admin.dashboard', 'Overzicht', 'admin.dashboard'],
    ['admin.inquiries', 'Aanvragen', 'admin.inquiries'],
    ['admin.stats', 'Statistieken', 'admin.stats'],
    ['admin.texts', "Pagina's en teksten", 'admin.texts'],
    ['admin.photos', "Foto's", 'admin.photos'],
    ['admin.posts.index', 'Blog', 'admin.posts.*'],
    ['admin.shoots.index', 'Aanbod (shoots)', 'admin.shoots.*'],
    ['admin.documents.index', 'Facturen en offertes', 'admin.documents.*'],
    ['admin.settings', 'Instellingen', 'admin.settings'],
    ['admin.terms', 'Algemene voorwaarden', 'admin.terms'],
  ] as [$r, $label, $pat])
   <a class="nv {{ request()->routeIs($pat) ? 'on' : '' }}" href="{{ route($r) }}">{{ $label }} @if($r === 'admin.inquiries' && $open)<span class="badge">{{ $open }}</span>@endif</a>
  @endforeach
  <div class="bottom">
   <a class="nv" href="{{ route('home') }}" target="_blank" rel="noopener">Bekijk website ↗</a>
   <a class="nv {{ request()->routeIs('admin.account') ? 'on' : '' }}" href="{{ route('admin.account') }}">Wachtwoord</a>
   <form method="post" action="{{ route('admin.logout') }}">@csrf<button>Uitloggen</button></form>
  </div>
 </aside>
 <main>
  @if(session('ok'))<div class="flash" role="status">{{ session('ok') }}</div>@endif
  @if($errors->any())<div class="errors" role="alert">@foreach($errors->all() as $e)<div>{{ $e }}</div>@endforeach</div>@endif
  @yield('content')
 </main>
</div>
<script>
document.querySelectorAll('[data-confirm-btn]').forEach(b=>b.addEventListener('click',e=>{if(!confirm(b.dataset.confirmBtn))e.preventDefault()}));
document.querySelectorAll('form[data-confirm]').forEach(f=>f.addEventListener('submit',e=>{if(!confirm(f.dataset.confirm))e.preventDefault()}));
document.querySelectorAll('input[type=file][data-preview]').forEach(i=>i.addEventListener('change',()=>{const t=document.getElementById(i.dataset.preview);if(t&&i.files[0]){t.src=URL.createObjectURL(i.files[0]);t.hidden=false}}));
</script>
@stack('scripts')
</body>
</html>
