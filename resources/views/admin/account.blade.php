@extends('admin.layout')
@section('title', 'Wachtwoord')
@section('content')
<div class="top"><div><h1>Wachtwoord wijzigen</h1><p>Je logt in met {{ auth()->user()->email }}.</p></div></div>
<form method="post" class="card" style="max-width:520px">
 @csrf
 <label>Huidig wachtwoord<input type="password" name="current" required autocomplete="current-password"></label>
 <label>Nieuw wachtwoord <small>Minstens 8 tekens</small><input type="password" name="password" required autocomplete="new-password"></label>
 <label>Nieuw wachtwoord nog een keer<input type="password" name="password_confirmation" required autocomplete="new-password"></label>
 <button class="btn">Opslaan</button>
</form>
@endsection
