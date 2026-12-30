<div class="steps rv">
 @foreach([1, 2, 3, 4] as $n) @if(site("step{$n}_title"))
 <div class="step"><h3>{{ site("step{$n}_title") }}</h3>{!! paras(site("step{$n}_text")) !!}</div>
 @endif @endforeach
</div>
