{{-- Paginakop: klein sierwoord, titel, korte tekst. $k = sleutelvoorvoegsel in Beheer > Pagina's en teksten. --}}
@php($heroIntro = $intro ?? site($k.'_intro'))
<section class="page-hero">
 @if(site($k.'_script'))<p class="script">{{ site($k.'_script') }}</p>@endif
 <h1>{{ $title ?? site($k.'_title') }}</h1>
 @if($heroIntro){!! paras($heroIntro, 'lead') !!}@endif
 <span class="orn" aria-hidden="true"></span>
</section>
