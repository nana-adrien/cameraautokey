<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">
    <title>@yield('title', __('admin.layout.dashboard')) · {{ __('admin.layout.title') }}</title>
    <link rel="icon" type="image/png" href="{{ asset('images/favicon-64.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('images/logo-camer-auto-key-160.png') }}">
    <link href="https://fonts.googleapis.com/css2?family=Barlow:wght@500;600;700;800;900&family=Barlow+Condensed:wght@700;800;900&family=DM+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    @include('partials.theme-init')
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}?v=10">
</head>
<body>
<div class="app">
    <aside class="sidebar" id="sidebar">
        <a href="{{ route('admin.dashboard') }}" class="logo">
            <img src="{{ asset('images/logo-camer-auto-key-160.png') }}" alt="" width="38" height="38" class="logo-img">
            <span>CAMER <b>AUTO KEY</b></span>
        </a>
        <a href="{{ route('admin.dashboard') }}" @class(['active' => request()->routeIs('admin.dashboard')])>📊 {{ __('admin.layout.dashboard') }}</a>

        <div class="group">{{ __('admin.layout.activity') }}</div>
        <a href="{{ route('admin.orders.index') }}" @class(['active' => request()->routeIs('admin.orders.*')])>🧾 {{ __('admin.layout.orders') }} @if (\App\Services\DemoFeatures::isLocked('orders_admin'))<span class="soon">{{ __('admin.layout.soon') }}</span>@elseif ($pendingOrders)<span class="count">{{ $pendingOrders }}</span>@endif</a>
        <a href="{{ route('admin.appointments.index') }}" @class(['active' => request()->routeIs('admin.appointments.*')])>📅 {{ __('admin.layout.appointments') }} @if (\App\Services\DemoFeatures::isLocked('appointments_admin'))<span class="soon">{{ __('admin.layout.soon') }}</span>@elseif ($pendingAppointments)<span class="count">{{ $pendingAppointments }}</span>@endif</a>
        <a href="{{ route('admin.messages.index') }}" @class(['active' => request()->routeIs('admin.messages.*')])>✉️ {{ __('admin.layout.messages') }} @if (\App\Services\DemoFeatures::isLocked('messages_admin'))<span class="soon">{{ __('admin.layout.soon') }}</span>@elseif ($unreadMessages)<span class="count">{{ $unreadMessages }}</span>@endif</a>
        <a href="{{ route('admin.analytics') }}" @class(['active' => request()->routeIs('admin.analytics')])>📈 {{ __('admin.layout.analytics') }} @if (\App\Services\DemoFeatures::isLocked('analytics'))<span class="soon">{{ __('admin.layout.soon') }}</span>@endif</a>
        <a href="{{ route('admin.technicians.index') }}" @class(['active' => request()->routeIs('admin.technicians.*')])>👷 {{ __('admin.layout.technicians') }} @if (\App\Services\DemoFeatures::isLocked('technicians'))<span class="soon">{{ __('admin.layout.soon') }}</span>@endif</a>
        <a href="{{ route('admin.applications.index') }}" @class(['active' => request()->routeIs('admin.applications.*')])>📄 {{ __('admin.layout.applications') }} @if (\App\Services\DemoFeatures::isLocked('recruitment'))<span class="soon">{{ __('admin.layout.soon') }}</span>@elseif ($newApplications)<span class="count">{{ $newApplications }}</span>@endif</a>
        @can('manage-configuration')
        <a href="{{ route('admin.users.index') }}" @class(['active' => request()->routeIs('admin.users.*')])>👥 {{ __('admin.layout.users') }} @if (\App\Services\DemoFeatures::isLocked('settings_admin'))<span class="soon">{{ __('admin.layout.soon') }}</span>@endif</a>
        @endcan

        <div class="group">{{ __('admin.layout.content') }}</div>
        <a href="{{ route('admin.services.index') }}" @class(['active' => request()->routeIs('admin.services.*')])>🛠️ {{ __('admin.layout.services') }} @if (\App\Services\DemoFeatures::isLocked('catalog_admin'))<span class="soon">{{ __('admin.layout.soon') }}</span>@endif</a>
        <a href="{{ route('admin.brands.index') }}" @class(['active' => request()->routeIs('admin.brands.*')])>🚗 {{ __('admin.layout.brands') }} @if (\App\Services\DemoFeatures::isLocked('catalog_admin'))<span class="soon">{{ __('admin.layout.soon') }}</span>@endif</a>
        <a href="{{ route('admin.testimonials.index') }}" @class(['active' => request()->routeIs('admin.testimonials.*')])>⭐ {{ __('admin.layout.testimonials') }} @if (\App\Services\DemoFeatures::isLocked('testimonials'))<span class="soon">{{ __('admin.layout.soon') }}</span>@endif</a>
        <a href="{{ route('admin.faqs.index') }}" @class(['active' => request()->routeIs('admin.faqs.*')])>❓ {{ __('admin.layout.faqs') }} @if (\App\Services\DemoFeatures::isLocked('faqs'))<span class="soon">{{ __('admin.layout.soon') }}</span>@endif</a>
        <a href="{{ route('admin.job-offers.index') }}" @class(['active' => request()->routeIs('admin.job-offers.*')])>💼 {{ __('admin.layout.job_offers') }} @if (\App\Services\DemoFeatures::isLocked('recruitment'))<span class="soon">{{ __('admin.layout.soon') }}</span>@endif</a>

        <div class="group">{{ __('admin.layout.configuration') }}</div>
        @can('manage-configuration')
        <a href="{{ route('admin.settings.edit') }}" @class(['open' => request()->routeIs('admin.settings.*')])>⚙️ {{ __('admin.layout.settings') }} @if (\App\Services\DemoFeatures::isLocked('settings_admin'))<span class="soon">{{ __('admin.layout.soon') }}</span>@endif</a>
        @if (request()->routeIs('admin.settings.*'))
            <div class="submenu">@include('admin.settings.links')</div>
        @endif
        @endcan
        <a href="{{ route('admin.account.edit') }}" @class(['active' => request()->routeIs('admin.account.*')])>👤 {{ __('admin.layout.account') }}</a>
        <a href="{{ route('home') }}" target="_blank">🌐 {{ __('admin.layout.view_site') }}</a>
    </aside>

    <div class="main">
        <header class="topbar">
            <button class="burger" type="button" aria-label="{{ __('admin.layout.menu') }}" onclick="document.getElementById('sidebar').classList.toggle('open')">☰</button>
            <span class="muted">@yield('title', __('admin.layout.dashboard'))</span>
            <div class="user">
                <span class="avatar">{{ mb_strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}</span>
                <span>{{ auth()->user()->name }}</span>
                @include('partials.theme-toggle')
                <nav class="lang-switch" aria-label="{{ __('common.lang.switch') }}">
                    @foreach (config('localization.supported') as $locale)
                        <a href="{{ route('locale.switch', $locale) }}" hreflang="{{ $locale }}" @class(['active' => app()->isLocale($locale)])>{{ strtoupper($locale) }}</a>
                    @endforeach
                </nav>
                <form method="POST" action="{{ route('admin.logout') }}">@csrf<button class="btn btn-light btn-sm">{{ __('admin.layout.logout') }}</button></form>
            </div>
        </header>
        <div class="content">
            @if (session('success'))
                <div class="alert alert-success">✔ {{ session('success') }}</div>
            @endif
            @if (session('error'))
                <div class="alert alert-error">{{ session('error') }}</div>
            @endif
            @if ($errors->any())
                <div class="alert alert-error">{{ __('admin.layout.fix_errors') }}</div>
            @endif
            @yield('content')
        </div>
    </div>
</div>
<script src="{{ asset('js/theme.js') }}?v=1"></script>
@stack('scripts')
</body>
</html>
