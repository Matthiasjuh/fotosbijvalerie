<a class="post rv" href="{{ route('post', $p->slug) }}">
 <div class="ph">@if($p->image)<img src="{{ img($p->image) }}" alt="" loading="lazy">@endif</div>
 <small>{{ $p->category }}</small>
 <h3>{{ $p->title }}</h3>
 <p>{{ $p->excerpt }}</p>
</a>
