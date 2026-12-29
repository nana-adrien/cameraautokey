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
    <form method="POST" action="{{ $action }}" class="login-card form">
        @csrf
        <input type="hidden" name="email" value="{{ $email }}">
        @isset($token)<input type="hidden" name="token" value="{{ $token }}">@endisset
        <div style="text-align:center">
            <img src="{{ asset('images/logo-camer-auto-key-160.png') }}" alt="CAMER AUTO KEY" width="76" height="76" class="login-logo">
            <h1 style="font-size:1.4rem">{{ $heading }}</h1>
            <p class="muted" style="margin:4px 0 0">{{ $intro }}</p>
        </div>
        <div class="field">
            <label for="password">{{ __('admin.account.new_password') }}</label>
            <input id="password" type="password" name="password" required autofocus autocomplete="new-password">
            <div class="help">{{ __('admin.account.password_help') }}</div>
            @foreach ($errors->all() as $error)<div class="err">{{ $error }}</div>@endforeach
        </div>
        <div class="field">
            <label for="password_confirmation">{{ __('admin.account.confirm_password') }}</label>
            <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password">
        </div>
        <button class="btn btn-primary" style="justify-content:center;padding:12px">{{ __('admin.account.save_password') }}</button>
        <div style="display:flex;justify-content:center">@include('partials.theme-toggle')</div>
    </form>
</div>
<script src="{{ asset('js/theme.js') }}?v=1"></script>
</body>
</html>
