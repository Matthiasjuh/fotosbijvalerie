{{-- Fotorij die Valerie zelf per pagina kiest (Beheer > Foto's > "Laat zien op"). --}}
@if(isset($row) && $row->count())
<section class="band {{ $soft ?? '' }}"><div class="wrap"><div class="mini">@foreach($row as $p)<img class="rv" src="{{ img($p->path) }}" alt="{{ $p->alt }}" loading="lazy">@endforeach</div></div></section>
@endif
