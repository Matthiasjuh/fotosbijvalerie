@extends('site.layout')
@section('title', site('meet_title'))
@section('description', 'Plan vrijblijvend een kennismaking met '.site('site_name').' voordat je een fotoshoot boekt.')
@section('content')
@include('site.hero', ['k' => 'meet', 'intro' => ''])
<section class="band" style="padding-top:10px"><div class="wrap contact">
 <div class="rv">
  @if(site('meet_photo'))<figure class="me arch" style="margin-bottom:30px"><img src="{{ img(site('meet_photo')) }}" alt=""></figure>@endif
  {!! paras(site('meet_text')) !!}
  <p class="sig">{{ site('about_sign') }}</p>
 </div>
 @php($options = array_values(array_filter(array_map('trim', preg_split('/\R/', site('meet_options'))))))
 <form method="post" action="{{ route('meet') }}" class="rv">
  @csrf
  @if(session('sent'))<p class="alert" role="status">Dank je wel{{ is_string(session('sent')) ? ', '.explode(' ', session('sent'))[0] : '' }}! {{ site('contact_thanks') }}</p>@endif
  @if($errors->any())<p class="alert err" role="alert">{{ $errors->first() }}</p>@endif
  <div class="hp" aria-hidden="true"><label>Website<input name="website" tabindex="-1" autocomplete="off"></label></div>
  <div class="row2">
   <label>Je naam<input name="name" value="{{ old('name') }}" required autocomplete="name"></label>
   <label>E-mailadres<input name="email" type="email" value="{{ old('email') }}" required autocomplete="email"></label>
  </div>
  @if($options)
  <fieldset class="opts"><legend>Hoe wil je kennismaken?</legend>
   @foreach($options as $i => $o)<label class="opt"><input type="radio" name="meet_how" value="{{ $o }}" @checked(old('meet_how', $options[0]) === $o)> <span>{{ $o }}</span></label>@endforeach
  </fieldset>
  @endif
  <div class="row2">
   <label>Welke shoot heb je in gedachten?<select name="shoot">
    @foreach($shoots as $s)<option @selected(old('shoot') === $s->name)>{{ $s->name }}</option>@endforeach
    <option @selected(old('shoot') === 'Bruiloft')>Bruiloft</option><option @selected(old('shoot', 'Weet ik nog niet') === 'Weet ik nog niet')>Weet ik nog niet</option>
   </select></label>
   <label>Wanneer komt het jou uit?<input name="period" value="{{ old('period') }}" placeholder="Bijvoorbeeld doordeweeks 's avonds"></label>
  </div>
  <label>Telefoonnummer (optioneel)<input name="phone" type="tel" value="{{ old('phone') }}" autocomplete="tel"></label>
  <label>Wil je alvast iets vertellen? (optioneel)<textarea name="message" placeholder="Waar denk je aan, waar twijfel je over...">{{ old('message') }}</textarea></label>
  <button class="btn" type="submit">{{ site('meet_button') }}</button>
  <p class="small-print">Helemaal vrijblijvend. Je gegevens worden alleen gebruikt om contact met je op te nemen.</p>
 </form>
</div></section>
@include('site.row', ['soft' => 'soft'])
@endsection
