@extends('site.layout')
@section('content')
<section class="band" style="padding-top:0"><div class="wrap hero">
 <div class="rv">
  <span class="hand">{{ site('hero_kicker') }}</span>
  <h1>{{ site('hero_title') }}</h1>
  <p class="lead">{{ site('hero_text') }}</p>
  <div class="ctas"><a class="btn" href="#prijzen">Bekijk de shoots</a><a class="btn line" href="#portfolio">Mijn werk</a></div>
  <ul class="trust"><li>{{ site('region') }}</li><li>Foto's binnen 4 weken online</li><li>50+ foto's in hoge resolutie</li></ul>
 </div>
 <div class="pic rv">
  <div class="arch"><img src="{{ img(site('hero_photo')) }}" alt="Foto door Foto's bij Valerie" fetchpriority="high"></div>
  <div class="pol"><div class="tape"></div><img src="{{ img(site('hero_polaroid')) }}" alt=""><span>{{ site('hero_polaroid_text') }}</span></div>
  <svg class="heart" viewBox="0 0 120 110" fill="none" aria-hidden="true"><path d="M60 100 C20 70 4 46 14 26 C24 6 50 8 60 30 C70 8 96 6 106 26 C116 46 100 70 60 100 Z" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"/></svg>
 </div>
</div></section>

@if($strip->count())
<div class="strip" aria-hidden="true"><div class="track">@foreach([1,2] as $_)@foreach($strip as $p)<img src="{{ img($p->path) }}" alt="" loading="lazy">@endforeach @endforeach</div></div>
@endif

<section class="band" id="over-mij"><div class="wrap over">
 <div class="wrapimg rv"><div class="arch"><img src="{{ img(site('about_photo')) }}" alt="Valerie" loading="lazy"></div><span class="hand">hoi!</span></div>
 <div class="rv">
  <span class="hand">over mij</span>
  <h2>{{ site('about_title') }}</h2>
  {!! paras(site('about_text')) !!}
  <div class="facts"><div><b>50+</b>foto's per shoot</div><div><b>4 weken</b>en je foto's staan online</div><div><b>1 uur</b>reisafstand vanaf 3247 BN</div></div>
  <p class="sig">{{ site('about_sign') }}</p>
 </div>
</div></section>

<section class="band linen" id="prijzen"><div class="wrap">
 <div class="head rv"><div><span class="hand">shoots &amp; prijzen</span><h2>{{ site('shoots_title') }}</h2></div><p class="lead">{{ site('shoots_intro') }}</p></div>
 <p class="hint">Veeg opzij voor alle shoots →</p>
 <div class="shoots" data-dots="d1">
 @foreach($shoots as $s)
  <article class="shoot rv">
   @if($s->image)<div class="arch"><img src="{{ img($s->image) }}" alt="{{ $s->name }}" loading="lazy"></div>@endif
   <div class="in">
    <h3>{{ $s->name }}</h3>
    <div class="price">{{ $s->price }}</div>
    <ul>@foreach($s->featureList() as $f)<li>{{ $f }}</li>@endforeach</ul>
    @if($s->note)<p class="note">{{ $s->note }}</p>@endif
    <a class="btn" href="#contact" data-shoot="{{ $s->name }}">Boek deze shoot</a>
   </div>
  </article>
 @endforeach
 </div>
 <div class="swipe" id="d1">@foreach($shoots as $s)<i class="{{ $loop->first ? 'on' : '' }}"></i>@endforeach</div>
</div></section>

<section class="band mocha"><div class="wrap">
 <div class="rv"><span class="hand">zo werkt het</span><h2>Van eerste berichtje tot jullie album</h2></div>
 <div class="steps rv">
  <div class="step"><h3>Kennismaken</h3><p>Je stuurt een aanvraag en we bespreken wat je voor ogen hebt: de sfeer, de plek en het moment.</p></div>
  <div class="step"><h3>Plannen</h3><p>We kiezen samen een datum en een locatie naar keuze binnen een uur van 3247 BN, of bij jullie thuis.</p></div>
  <div class="step"><h3>De shoot</h3><p>Ontspannen en zonder haast. Ik help je met houdingen, jullie hoeven alleen maar jezelf te zijn.</p></div>
  <div class="step"><h3>Jullie foto's</h3><p>Binnen 4 weken staan de bewerkte foto's in hoge resolutie online voor jullie klaar.</p></div>
 </div>
</div></section>

<section class="band mocha" id="bruiloft" style="background:var(--deep)"><div class="wrap wed">
 <div class="rv">
  <span class="hand">jullie grote dag</span>
  <h2>{{ site('wedding_title') }}</h2>
  {!! paras(site('wedding_text'), 'lead') !!}
  <a class="btn" href="#contact" data-shoot="Bruiloft">{{ site('wedding_button') }}</a>
 </div>
 <div class="arch rv"><img src="{{ img(site('wedding_photo')) }}" alt="Bruiloft" loading="lazy"></div>
</div></section>

@if($photos->count())
<section class="band" id="portfolio"><div class="wrap">
 <div class="head rv"><div><span class="hand">portfolio</span><h2>Een kijkje in mijn werk</h2></div>
  <div class="filters" id="filters" role="group" aria-label="Filter portfolio">
   <button type="button" aria-pressed="true" data-c="Alles">Alles</button>
   @foreach(config('site.categories') as $c) @if($photos->contains('category', $c))<button type="button" aria-pressed="false" data-c="{{ $c }}">{{ $c }}</button>@endif @endforeach
  </div></div>
 <div class="grid" id="grid">
  @foreach($photos as $p)<button type="button" data-c="{{ $p->category }}" data-src="{{ img($p->path) }}" aria-label="Vergroot foto: {{ $p->category }}"><img src="{{ img($p->path) }}" alt="{{ $p->alt }}" loading="lazy"><span>{{ $p->category }}</span></button>@endforeach
 </div>
</div></section>
<dialog id="lb"><button class="x" aria-label="Sluiten">×</button><img id="lbi" alt=""></dialog>
@endif

@if($posts->count())
<section class="band linen" id="blog"><div class="wrap">
 <div class="head rv"><div><span class="hand">blog</span><h2>Verhalen en tips</h2></div><a class="btn line" href="{{ route('blog') }}">Alle berichten</a></div>
 <div class="posts" data-dots="d2">@foreach($posts as $p) @include('site.card', ['p' => $p]) @endforeach</div>
 <div class="swipe" id="d2">@foreach($posts as $p)<i class="{{ $loop->first ? 'on' : '' }}"></i>@endforeach</div>
</div></section>
@endif

<section class="band"><div class="wrap ig">
 <div class="rv">
  <div class="prof"><img src="{{ img('photos/profiel.jpg') }}" alt=""><div><b>{{ '@'.site('instagram') }}</b><br><span style="color:var(--muted)">Fotograaf</span></div></div>
  <span class="hand">volg mij</span>
  <h2>Nog meer moois op Instagram</h2>
  <p>Daar deel ik regelmatig nieuwe shoots, en af en toe een kijkje achter de schermen.</p>
  <a class="btn line" href="https://www.instagram.com/{{ site('instagram') }}/" rel="noopener">Naar Instagram</a>
 </div>
 <div class="igg rv">@foreach($strip->take(6) as $p)<a href="https://www.instagram.com/{{ site('instagram') }}/" rel="noopener"><img src="{{ img($p->path) }}" alt="{{ $p->alt }}" loading="lazy"></a>@endforeach</div>
</div></section>

<section class="band linen" id="contact"><div class="wrap contact">
 <div class="rv">
  <span class="hand">contact</span>
  <h2>{{ site('contact_title') }}</h2>
  <p class="lead">{{ site('contact_text') }}</p>
  <ul class="ci">
   <li><span>E-mail</span><a href="mailto:{{ site('email') }}">{{ site('email') }}</a></li>
   @if(site('phone'))<li><span>Telefoon en WhatsApp</span><span>{{ site('phone') }}</span></li>@endif
   <li><span>Instagram</span><a href="https://www.instagram.com/{{ site('instagram') }}/" rel="noopener">{{ '@'.site('instagram') }}</a></li>
   <li><span>Regio</span><span>{{ site('region') }}</span></li>
  </ul>
 </div>
 <form method="post" action="{{ route('contact') }}" class="rv">
  @csrf
  @if(session('sent'))<p class="alert" role="status">Dank je wel{{ is_string(session('sent')) ? ', '.explode(' ', session('sent'))[0] : '' }}! Je aanvraag is binnen. Ik neem zo snel mogelijk contact met je op.</p>@endif
  @if($errors->any())<p class="alert err" role="alert">{{ $errors->first() }}</p>@endif
  <div class="hp" aria-hidden="true"><label>Website<input name="website" tabindex="-1" autocomplete="off"></label></div>
  <div class="row2">
   <label>Jullie naam<input name="name" value="{{ old('name') }}" required autocomplete="name"></label>
   <label>E-mailadres<input name="email" type="email" value="{{ old('email') }}" required autocomplete="email"></label>
  </div>
  <div class="row2">
   <label>Soort shoot<select id="shoot" name="shoot">
    @foreach($shoots as $s)<option @selected(old('shoot') === $s->name)>{{ $s->name }}</option>@endforeach
    <option @selected(old('shoot') === 'Bruiloft')>Bruiloft</option><option>Weet ik nog niet</option>
   </select></label>
   <label>Gewenste periode<input name="period" value="{{ old('period') }}" placeholder="Bijvoorbeeld mei 2027"></label>
  </div>
  <label>Telefoonnummer (optioneel)<input name="phone" type="tel" value="{{ old('phone') }}" autocomplete="tel"></label>
  <label>Vertel iets over jullie<textarea name="message" placeholder="Met wie, welke sfeer, een plek die jullie dierbaar is...">{{ old('message') }}</textarea></label>
  <button class="btn" type="submit">Verstuur je aanvraag</button>
  <p style="font-size:13px;color:var(--muted);margin:0">Je gegevens worden alleen gebruikt om contact met je op te nemen. Lees ook de <a href="{{ route('terms') }}">algemene voorwaarden</a>.</p>
 </form>
</div></section>
@endsection
