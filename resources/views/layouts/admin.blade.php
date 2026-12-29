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
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    @include('partials.theme-init')
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}?v=13">
    <link rel="stylesheet" href="{{ asset('css/steps.css') }}?v=1">
</head>
<body data-loading="{{ __('admin.crud.loading') }}" data-failed="{{ __('admin.crud.failed') }}" data-expired="{{ __('admin.crud.expired') }}">
<div class="app">
    <aside class="sidebar" id="sidebar">
        <a href="{{ route('admin.dashboard') }}" class="logo">
            <img src="{{ asset('images/logo-camer-auto-key-160.png') }}" alt="" width="38" height="38" class="logo-img">
            <span>CAMER <b>AUTO KEY</b></span>
        </a>
        <a href="{{ route('admin.dashboard') }}" @class(['active' => request()->routeIs('admin.dashboard')])><i class="fas fa-tachometer-alt" aria-hidden="true"></i> {{ __('admin.layout.dashboard') }}</a>

        <div class="group">{{ __('admin.layout.activity') }}</div>
        <a href="{{ route('admin.orders.index') }}" @class(['active' => request()->routeIs('admin.orders.*')])><i class="fas fa-clipboard-list" aria-hidden="true"></i> {{ __('admin.layout.orders') }} @if (\App\Services\DemoFeatures::isLocked('orders_admin'))<span class="soon">{{ __('admin.layout.soon') }}</span>@elseif ($pendingOrders)<span class="count">{{ $pendingOrders }}</span>@endif</a>
        <a href="{{ route('admin.appointments.index') }}" @class(['active' => request()->routeIs('admin.appointments.*')])><i class="fas fa-calendar-check" aria-hidden="true"></i> {{ __('admin.layout.appointments') }} @if (\App\Services\DemoFeatures::isLocked('appointments_admin'))<span class="soon">{{ __('admin.layout.soon') }}</span>@elseif ($pendingAppointments)<span class="count">{{ $pendingAppointments }}</span>@endif</a>
        <a href="{{ route('admin.messages.index') }}" @class(['active' => request()->routeIs('admin.messages.*')])><i class="fas fa-envelope" aria-hidden="true"></i> {{ __('admin.layout.messages') }} @if (\App\Services\DemoFeatures::isLocked('messages_admin'))<span class="soon">{{ __('admin.layout.soon') }}</span>@elseif ($unreadMessages)<span class="count">{{ $unreadMessages }}</span>@endif</a>
        <a href="{{ route('admin.analytics') }}" @class(['active' => request()->routeIs('admin.analytics')])><i class="fas fa-chart-line" aria-hidden="true"></i> {{ __('admin.layout.analytics') }} @if (\App\Services\DemoFeatures::isLocked('analytics'))<span class="soon">{{ __('admin.layout.soon') }}</span>@endif</a>
        <a href="{{ route('admin.technicians.index') }}" @class(['active' => request()->routeIs('admin.technicians.*')])><i class="fas fa-hard-hat" aria-hidden="true"></i> {{ __('admin.layout.technicians') }} @if (\App\Services\DemoFeatures::isLocked('technicians'))<span class="soon">{{ __('admin.layout.soon') }}</span>@endif</a>
        <a href="{{ route('admin.applications.index') }}" @class(['active' => request()->routeIs('admin.applications.*')])><i class="fas fa-file-alt" aria-hidden="true"></i> {{ __('admin.layout.applications') }} @if (\App\Services\DemoFeatures::isLocked('recruitment'))<span class="soon">{{ __('admin.layout.soon') }}</span>@elseif ($newApplications)<span class="count">{{ $newApplications }}</span>@endif</a>
        @can('manage-configuration')
        <a href="{{ route('admin.users.index') }}" @class(['active' => request()->routeIs('admin.users.*')])><i class="fas fa-users" aria-hidden="true"></i> {{ __('admin.layout.users') }} @if (\App\Services\DemoFeatures::isLocked('settings_admin'))<span class="soon">{{ __('admin.layout.soon') }}</span>@endif</a>
        @endcan

        <div class="group">{{ __('admin.layout.content') }}</div>
        <a href="{{ route('admin.services.index') }}" @class(['active' => request()->routeIs('admin.services.*')])><i class="fas fa-tools" aria-hidden="true"></i> {{ __('admin.layout.services') }} @if (\App\Services\DemoFeatures::isLocked('catalog_admin'))<span class="soon">{{ __('admin.layout.soon') }}</span>@endif</a>
        <a href="{{ route('admin.brands.index') }}" @class(['active' => request()->routeIs('admin.brands.*')])><i class="fas fa-car" aria-hidden="true"></i> {{ __('admin.layout.brands') }} @if (\App\Services\DemoFeatures::isLocked('catalog_admin'))<span class="soon">{{ __('admin.layout.soon') }}</span>@endif</a>
        <a href="{{ route('admin.testimonials.index') }}" @class(['active' => request()->routeIs('admin.testimonials.*')])><i class="fas fa-star" aria-hidden="true"></i> {{ __('admin.layout.testimonials') }} @if (\App\Services\DemoFeatures::isLocked('testimonials'))<span class="soon">{{ __('admin.layout.soon') }}</span>@endif</a>
        <a href="{{ route('admin.faqs.index') }}" @class(['active' => request()->routeIs('admin.faqs.*')])><i class="fas fa-question-circle" aria-hidden="true"></i> {{ __('admin.layout.faqs') }} @if (\App\Services\DemoFeatures::isLocked('faqs'))<span class="soon">{{ __('admin.layout.soon') }}</span>@endif</a>
        <a href="{{ route('admin.job-offers.index') }}" @class(['active' => request()->routeIs('admin.job-offers.*')])><i class="fas fa-briefcase" aria-hidden="true"></i> {{ __('admin.layout.job_offers') }} @if (\App\Services\DemoFeatures::isLocked('recruitment'))<span class="soon">{{ __('admin.layout.soon') }}</span>@endif</a>

        <div class="group">{{ __('admin.layout.configuration') }}</div>
        @can('manage-configuration')
        <a href="{{ route('admin.settings.edit') }}" @class(['open' => request()->routeIs('admin.settings.*')])><i class="fas fa-cog" aria-hidden="true"></i> {{ __('admin.layout.settings') }} @if (\App\Services\DemoFeatures::isLocked('settings_admin'))<span class="soon">{{ __('admin.layout.soon') }}</span>@endif</a>
        @if (request()->routeIs('admin.settings.*'))
            <div class="submenu">@include('admin.settings.links')</div>
        @endif
        @endcan
        <a href="{{ route('admin.account.edit') }}" @class(['active' => request()->routeIs('admin.account.*')])><i class="fas fa-user-circle" aria-hidden="true"></i> {{ __('admin.layout.account') }}</a>
        <a href="{{ route('home') }}" target="_blank"><i class="fas fa-external-link-alt" aria-hidden="true"></i> {{ __('admin.layout.view_site') }}</a>
    </aside>

    <div class="main">
        <header class="topbar">
            <button class="burger" type="button" aria-label="{{ __('admin.layout.menu') }}" onclick="document.getElementById('sidebar').classList.toggle('open')"><i class="fas fa-bars" aria-hidden="true"></i></button>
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
                <form method="POST" action="{{ route('admin.logout') }}">@csrf<button class="btn btn-light btn-sm logout" title="{{ __('admin.layout.logout') }}" aria-label="{{ __('admin.layout.logout') }}"><i class="fas fa-sign-out-alt" aria-hidden="true"></i> <span>{{ __('admin.layout.logout') }}</span></button></form>
            </div>
        </header>
        <div class="content">
            @if (session('success'))
                <div class="alert alert-success"><i class="fas fa-check-circle" aria-hidden="true"></i> {{ session('success') }}</div>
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
<x-drawer id="drawer-remote" />
<script src="{{ asset('js/theme.js') }}?v=1"></script>
<script src="{{ asset('js/admin.js') }}?v=2"></script>
<script src="{{ asset('js/steps.js') }}?v=1"></script>
@stack('scripts')
</body>
</html>
