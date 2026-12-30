{{-- "Plan een kennismaking": voor wie Valerie eerst wil leren kennen voordat ze een shoot boeken. --}}
<section class="band meetb {{ $soft ?? '' }}"><div class="wrap split">
 <div class="rv">
  @if(site('meet_script'))<p class="script">{{ site('meet_script') }}</p>@endif
  <h2>{{ site('meet_title') }}</h2>
  {!! paras(site('meet_text')) !!}
  <a class="btn" href="{{ route('meet') }}">{{ site('meet_button') }}</a>
 </div>
 @if(site('meet_photo'))<figure class="me arch rv"><img src="{{ img(site('meet_photo')) }}" alt="" loading="lazy"></figure>@endif
</div></section>
