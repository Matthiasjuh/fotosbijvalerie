<!DOCTYPE html>
<html lang="nl">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><meta name="robots" content="noindex">
<title>Inloggen · {{ site('site_name') }}</title>
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@500&family=Jost:wght@400;500&family=Sacramento&display=swap" rel="stylesheet">
<link rel="stylesheet" href="{{ asset('css/admin.css') }}">
</head>
<body class="login">
<form class="card" method="post" action="{{ route('admin.login') }}">
 @csrf
 <span class="logo">foto's bij Valerie</span>
 <p style="text-align:center;color:var(--muted);margin-top:0">Log in om je website aan te passen</p>
 @if($errors->any())<div class="errors">{{ $errors->first() }}</div>@endif
 <label>E-mailadres<input type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username"></label>
 <label>Wachtwoord<input type="password" name="password" required autocomplete="current-password"></label>
 <button class="btn" style="width:100%">Inloggen</button>
</form>
</body>
</html>
