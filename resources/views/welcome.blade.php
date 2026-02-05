<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Vendedor Mobile') }}</title>
    <style>
        body { font-family: Arial, sans-serif; background:#f7f7f7; margin:0; }
        .wrap { min-height:100vh; display:flex; align-items:center; justify-content:center; padding:32px; }
        .card { background:#fff; padding:32px; border-radius:12px; box-shadow:0 8px 24px rgba(0,0,0,.08); text-align:center; max-width:520px; width:100%; }
        .logo { max-width:160px; width:100%; height:auto; margin:0 auto 16px; display:block; }
        .title { font-size:24px; font-weight:700; margin:0 0 8px; }
        .subtitle { color:#666; margin:0 0 24px; }
        .actions a { display:inline-block; padding:10px 18px; border-radius:8px; text-decoration:none; margin:4px; }
        .primary { background:#1f7a5a; color:#fff; }
        .ghost { border:1px solid #ccc; color:#333; }
    </style>
</head>
<body>
<div class="wrap">
    <div class="card">
        <img src="{{ asset('images/logo-jb-engineer.jpeg') }}" alt="JB Engineer" class="logo">
        <h1 class="title">{{ config('app.name', 'Vendedor Mobile') }}</h1>
        <p class="subtitle">Soluções pensadas, sistemas confiáveis.</p>

        <div class="actions">
            @if (Route::has('login'))
                <a class="primary" href="{{ route('login') }}">Entrar</a>
            @endif
            @if (Route::has('register'))
                <a class="ghost" href="{{ route('register') }}">Registar</a>
            @endif
        </div>
    </div>
</div>
</body>
</html>
