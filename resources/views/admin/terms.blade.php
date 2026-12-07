@extends('admin.layout')
@section('title', 'Algemene voorwaarden')
@section('content')
<div class="top"><div><h1>Algemene voorwaarden</h1><p>Deze tekst staat op <a href="{{ route('terms') }}" target="_blank" rel="noopener">/algemene-voorwaarden</a>.</p></div></div>
<form method="post" class="card">
 @csrf
 <div class="help">Een regel die begint met <code>## </code> wordt een kopje. Regels die beginnen met <code>1. </code>, <code>2. </code> worden een genummerde lijst. Een lege regel begint een nieuwe alinea.</div>
 <label>Tekst<textarea class="big" name="terms">{{ old('terms', site('terms')) }}</textarea></label>
 <div class="bar"><button class="btn">Opslaan</button></div>
</form>
@endsection
