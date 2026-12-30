@php($name = site('site_name'))
@php($photo = img(site('lock_photo') ?: site('hero_photo')))
<!DOCTYPE html>
<html lang="nl">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex">
<title>{{ $name }} · {{ site('lock_script') }}</title>
<meta name="description" content="{{ site('lock_title') }}">
<meta property="og:title" content="{{ $name }}">
<meta property="og:description" content="{{ site('lock_title') }}">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="{{ \App\Support\Theme::fontsUrl() }}" rel="stylesheet">
<style>
:root{--bg:#fff;--soft:#faf5ef;--ink:#5a4036;--muted:#8c7468;--acc:#7b5e57;--beige:#e8d9c8;
--serif:"Cormorant Garamond",Georgia,serif;--sans:Jost,system-ui,sans-serif;--script:Allura,"Cormorant Garamond",cursive}
</style>
@if($themeCss = \App\Support\Theme::css())<style>{!! $themeCss !!}</style>@endif
<style>
*{box-sizing:border-box}
html,body{height:100%;margin:0}
body{background:var(--soft);color:var(--ink);font-family:var(--sans);overflow:hidden;-webkit-font-smoothing:antialiased}
.stage{position:fixed;inset:0;--x:50%;--y:45%;--r:0px}
.ph{position:absolute;inset:-6%;background:url("{{ $photo }}") center/cover no-repeat;animation:drift 38s ease-in-out infinite alternate}
.ph.blur{filter:blur(22px) saturate(.75) brightness(1.08);transform:scale(1.08)}
.ph.peek{filter:saturate(.95);-webkit-mask:radial-gradient(circle at var(--x) var(--y),#000 0,#000 calc(var(--r)*.55),transparent var(--r));mask:radial-gradient(circle at var(--x) var(--y),#000 0,#000 calc(var(--r)*.55),transparent var(--r));transition:--r .6s}
@keyframes drift{from{transform:scale(1.08) translate(0,0)}to{transform:scale(1.14) translate(-2%,1.5%)}}
.veil{position:absolute;inset:0;background:radial-gradient(ellipse at 50% 50%,color-mix(in srgb,var(--soft) 82%,transparent) 0,color-mix(in srgb,var(--soft) 55%,transparent) 38%,color-mix(in srgb,var(--soft) 20%,transparent) 75%);pointer-events:none}
.grain{position:absolute;inset:0;opacity:.18;mix-blend-mode:multiply;pointer-events:none;background-image:url("data:image/svg+xml;utf8,<svg xmlns='http://www.w3.org/2000/svg' width='160' height='160'><filter id='n'><feTurbulence type='fractalNoise' baseFrequency='.9' numOctaves='2' stitchTiles='stitch'/><feColorMatrix values='0 0 0 0 .35 0 0 0 0 .25 0 0 0 0 .2 0 0 0 .5 0'/></filter><rect width='100%' height='100%' filter='url(%23n)'/></svg>")}
main{position:relative;z-index:2;height:100%;display:grid;place-items:center;text-align:center;padding:24px;pointer-events:none}
.box{max-width:560px;pointer-events:auto}
.lock{width:58px;height:58px;margin:0 auto 26px;border:1px solid color-mix(in srgb,var(--acc) 55%,transparent);border-radius:50%;display:grid;place-items:center;opacity:0;animation:up 1.4s .2s ease forwards}
.lock svg{width:22px;height:22px;fill:none;stroke:var(--acc);stroke-width:1.2;stroke-linecap:round}
.lock .sh{transform-origin:16px 8px;animation:wiggle 6s 3s ease-in-out infinite}
@keyframes wiggle{0%,92%,100%{transform:rotate(0)}95%{transform:rotate(-8deg)}98%{transform:rotate(5deg)}}
.script{font-family:var(--script);font-size:clamp(54px,11vw,96px);line-height:1;color:var(--acc);margin:0 0 6px;font-weight:400}
.script span{display:inline-block;opacity:0;filter:blur(8px);transform:translateY(8px);animation:ink .9s ease forwards}
@keyframes ink{to{opacity:1;filter:blur(0);transform:none}}
.name{font-family:var(--serif);letter-spacing:.42em;text-transform:uppercase;font-size:13px;color:var(--muted);margin:0 0 28px;padding-left:.42em;opacity:0;animation:up 1.2s 1.6s ease forwards}
.rule{width:0;height:1px;background:var(--acc);opacity:.45;margin:0 auto 28px;animation:draw 1.6s 2s ease forwards}
@keyframes draw{to{width:84px}}
h1{font-family:var(--serif);font-weight:400;font-size:clamp(26px,4.4vw,38px);line-height:1.2;margin:0 0 14px;opacity:0;animation:up 1.2s 2.3s ease forwards}
p{font-size:16px;line-height:1.75;color:var(--muted);margin:0 auto 30px;max-width:440px;opacity:0;animation:up 1.2s 2.6s ease forwards;white-space:pre-line}
.ig{display:inline-flex;align-items:center;gap:10px;color:var(--ink);text-decoration:none;font-size:14px;letter-spacing:.12em;text-transform:uppercase;padding:12px 22px;border:1px solid color-mix(in srgb,var(--acc) 40%,transparent);border-radius:999px;background:color-mix(in srgb,var(--bg) 60%,transparent);backdrop-filter:blur(6px);opacity:0;animation:up 1.2s 3s ease forwards;transition:background .3s,border-color .3s}
.ig:hover{background:var(--bg);border-color:var(--acc)}
.ig svg{width:17px;height:17px;fill:none;stroke:currentColor;stroke-width:1.4}
.hint{position:fixed;bottom:22px;left:0;right:0;text-align:center;font-size:12px;letter-spacing:.2em;text-transform:uppercase;color:var(--ink);opacity:0;animation:up 1.5s 4s ease forwards,breathe 4s 5.5s ease-in-out infinite;z-index:2}
@keyframes up{from{opacity:0;transform:translateY(12px)}to{opacity:1;transform:none}}
@keyframes breathe{50%{opacity:.4}}
@media (prefers-reduced-motion:reduce){*,*::before,*::after{animation-duration:.01s!important;animation-delay:0s!important;animation-iteration-count:1!important}}
</style>
</head>
<body>
<div class="stage" id="stage" aria-hidden="true">
 <div class="ph blur"></div>
 <div class="ph peek" id="peek"></div>
 <div class="veil"></div>
 <div class="grain"></div>
</div>
<main>
 <div class="box">
  <div class="lock" aria-hidden="true"><svg viewBox="0 0 32 32"><rect x="8" y="14" width="16" height="13" rx="2.5"/><path class="sh" d="M11.5 14v-3.5a4.5 4.5 0 0 1 9 0V14"/><circle cx="16" cy="20" r="1.2"/></svg></div>
  <div class="script" aria-label="{{ site('lock_script') }}">@foreach(mb_str_split(site('lock_script')) as $i => $ch)<span style="animation-delay:{{ number_format(.5 + $i * .09, 2) }}s">{{ $ch === ' ' ? "\u{00A0}" : $ch }}</span>@endforeach</div>
  <div class="name">{{ $name }}</div>
  <div class="rule"></div>
  <h1>{{ site('lock_title') }}</h1>
  <p>{{ site('lock_text') }}</p>
  @if(site('instagram'))
  <a class="ig" href="https://www.instagram.com/{{ site('instagram') }}/" target="_blank" rel="noopener"><svg viewBox="0 0 24 24"><rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.3" cy="6.7" r=".6"/></svg> Kijk alvast mee op Instagram</a>
  @endif
 </div>
</main>
<div class="hint" id="hint">Beweeg om een glimp op te vangen</div>
<script>
(function(){
 var s=document.getElementById('stage'),h=document.getElementById('hint'),r=0,tr=0,x=50,y=45,tx=50,ty=45,last=0,auto=true;
 var touch=matchMedia('(hover:none)').matches; if(touch)h.textContent='Tik om een glimp op te vangen';
 function at(px,py){tx=px/innerWidth*100;ty=py/innerHeight*100;tr=Math.min(innerWidth,innerHeight)*(touch?.34:.2);last=Date.now();auto=false}
 addEventListener('pointermove',function(e){at(e.clientX,e.clientY)});
 addEventListener('pointerdown',function(e){at(e.clientX,e.clientY)});
 addEventListener('pointerleave',function(){tr=0});
 if(matchMedia('(prefers-reduced-motion:reduce)').matches)return;
 (function loop(t){
  if(Date.now()-last>(touch?1800:3500)){ if(!auto){auto=true} tr=Math.min(innerWidth,innerHeight)*.12*(.6+.4*Math.sin(t/2300)); tx=50+28*Math.sin(t/5200); ty=48+18*Math.cos(t/4100); }
  x+=(tx-x)*.08;y+=(ty-y)*.08;r+=(tr-r)*.07;
  s.style.setProperty('--x',x+'%');s.style.setProperty('--y',y+'%');s.style.setProperty('--r',r+'px');
  requestAnimationFrame(loop);
 })(0);
})();
</script>
</body>
</html>
