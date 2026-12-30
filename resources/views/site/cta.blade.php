<section class="band cta"><div class="wrap rv">
 @if(site('contact_script'))<p class="script">{{ site('contact_script') }}</p>@endif
 <h2>{{ site('contact_title') }}</h2>
 {!! paras(site('contact_text'), 'lead') !!}
 <a class="btn" href="{{ route('contact.show') }}">{{ site('contact_button') }}</a>
 <p class="cta-or">Liever eerst kennismaken? <a href="{{ route('meet') }}">{{ site('meet_button') }}</a></p>
</div></section>
