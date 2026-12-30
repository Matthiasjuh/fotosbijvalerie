@extends('site.layout')
@section('title', 'Contact')
@section('content')
@include('site.hero', ['k' => 'contact', 'intro' => site('contact_text')])
<section class="band" style="padding-top:10px"><div class="wrap contact">
 <ul class="ci rv">
  <li><span>E-mail</span><a href="mailto:{{ site('email') }}">{{ site('email') }}</a></li>
  @if(site('phone'))<li><span>Telefoon en WhatsApp</span><span>{{ site('phone') }}</span></li>@endif
  <li><span>Instagram</span><a href="https://www.instagram.com/{{ site('instagram') }}/" rel="noopener">{{ '@'.site('instagram') }}</a></li>
  @if(site('address'))<li><span>Adres</span><span>{!! nl2br(e(site('address'))) !!}</span></li>@endif
  <li><span>Regio</span><span>{{ site('region') }}</span></li>
  <li><span>Eerst kennismaken?</span><a href="{{ route('meet') }}">{{ site('meet_button') }}</a></li>
 </ul>
 @php($pick = old('shoot', $chosen))
 <form method="post" action="{{ route('contact') }}" class="rv">
  @csrf
  @if(session('sent'))<p class="alert" role="status">Dank je wel{{ is_string(session('sent')) ? ', '.explode(' ', session('sent'))[0] : '' }}! {{ site('contact_thanks') }}</p>@endif
  @if($errors->any())<p class="alert err" role="alert">{{ $errors->first() }}</p>@endif
  <div class="hp" aria-hidden="true"><label>Website<input name="website" tabindex="-1" autocomplete="off"></label></div>
  <div class="row2">
   <label>Jullie naam<input name="name" value="{{ old('name') }}" required autocomplete="name"></label>
   <label>E-mailadres<input name="email" type="email" value="{{ old('email') }}" required autocomplete="email"></label>
  </div>
  <div class="row2">
   <label>Soort shoot<select name="shoot">
    @foreach($shoots as $s)<option @selected($pick === $s->name)>{{ $s->name }}</option>@endforeach
    <option @selected($pick === 'Bruiloft')>Bruiloft</option><option @selected($pick === 'Kennismaking')>Kennismaking</option><option @selected($pick === 'Weet ik nog niet')>Weet ik nog niet</option>
   </select></label>
   <label>Gewenste periode<input name="period" value="{{ old('period') }}" placeholder="Bijvoorbeeld mei 2027"></label>
  </div>
  <label>Telefoonnummer (optioneel)<input name="phone" type="tel" value="{{ old('phone') }}" autocomplete="tel"></label>
  <label>Vertel iets over jullie<textarea name="message" placeholder="Met wie, welke sfeer, een plek die jullie dierbaar is...">{{ old('message') }}</textarea></label>
  <button class="btn" type="submit">Verstuur je aanvraag</button>
  <p class="small-print">Je gegevens worden alleen gebruikt om contact met je op te nemen. Lees ook de <a href="{{ route('terms') }}">algemene voorwaarden</a>.</p>
 </form>
</div></section>
@include('site.row', ['soft' => 'soft'])
@endsection
