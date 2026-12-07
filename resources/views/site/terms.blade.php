@extends('site.layout')
@section('title', "Algemene voorwaarden | Foto's bij Valerie")
@section('content')
<section class="page-hero"><span class="hand">goed om te weten</span><h1>Algemene voorwaarden</h1></section>
<section class="band" style="padding-top:10px"><div class="article prose terms-text">
 {!! \Illuminate\Support\Str::markdown(site('terms') ?: file_get_contents(resource_path('content/voorwaarden.md')), ['html_input' => 'escape', 'allow_unsafe_links' => false]) !!}
</div></section>
@endsection
