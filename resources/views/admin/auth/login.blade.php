<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">
    <title>{{ __('admin.login.title') }}</title>
    <link rel="icon" type="image/png" href="{{ asset('images/favicon-64.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('images/logo-camer-auto-key-160.png') }}">
    <link href="https://fonts.googleapis.com/css2?family=Barlow:wght@500;600;700;800;900&family=Barlow+Condensed:wght@700;800;900&family=DM+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    @include('partials.theme-init')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}?v=13">
</head>
<body>
<div class="login-page">
    <form method="POST" action="{{ route('admin.login.attempt') }}" class="login-card form">
        @csrf
        <div style="text-align:center">
            <img src="{{ asset('images/logo-camer-auto-key-160.png') }}" alt="CAMER AUTO KEY" width="76" height="76" class="login-logo">
            <h1 style="font-size:1.4rem">CAMER AUTO KEY</h1>
            <p class="muted" style="margin:4px 0 0">{{ __('admin.login.subtitle') }}</p>
        </div>
        @if (session('success'))<div class="alert alert-success" style="margin:0">{{ session('success') }}</div>@endif
        @if (session('error'))<div class="alert alert-error" style="margin:0">{{ session('error') }}</div>@endif
        <div class="field">
            <label for="email">{{ __('admin.orders.email') }}</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username">
            @error('email')<div class="err">{{ $message }}</div>@enderror
        </div>
        <div class="field">
            <label for="password">{{ __('admin.login.password') }}</label>
            <input id="password" type="password" name="password" required autocomplete="current-password">
        </div>
        <label class="switch"><input type="checkbox" name="remember" value="1"> {{ __('admin.login.remember') }}</label>
        <button class="btn btn-primary" style="justify-content:center;padding:12px">{{ __('admin.login.submit') }}</button>
        <a href="{{ route('admin.password.request') }}" style="text-align:center;font-size:.88rem;font-weight:700">{{ __('admin.account.forgot') }}</a>
        <a href="{{ route('home') }}" class="muted" style="text-align:center;font-size:.88rem">{{ __('admin.login.back') }}</a>
        <div style="display:flex;justify-content:center">@include('partials.theme-toggle')</div>
    </form>
</div>
<script src="{{ asset('js/theme.js') }}?v=1"></script>
</body>
</html>
