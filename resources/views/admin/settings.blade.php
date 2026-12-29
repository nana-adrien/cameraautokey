@extends('layouts.admin')
@section('title', __('admin.layout.settings'))

@section('content')
<div class="page-head"><h1>{{ __('admin.settings.heading') }}</h1></div>
<nav class="tabs settings-tabs" aria-label="{{ __('admin.settings.heading') }}">
    @foreach ($groups as $group => $keys)
        <a href="#{{ $group }}">{{ __("admin.settings.groups.$group.title") }}</a>
    @endforeach
    <a href="#telegram">{{ __('admin.telegram.title') }}</a>
    <a href="{{ route('admin.users.index') }}">{{ __('admin.layout.users') }}</a>
</nav>

<form method="POST" action="{{ route('admin.settings.update') }}" class="settings-form">
    @csrf @method('PUT')
    @foreach ($groups as $group => $keys)
        <section class="card form settings-section" id="{{ $group }}">
            <div>
                <h2>{{ __("admin.settings.groups.$group.title") }}</h2>
                <p class="muted">{{ __("admin.settings.groups.$group.help") }}</p>
            </div>
            @foreach ($keys as $key)
                @php
                    $label = __("admin.settings.labels.$key");
                    $help = 'admin.settings.help.'.\Illuminate\Support\Str::after($key, '_');
                    $value = old($key, $values[$key] ?? '');
                @endphp
                <div class="field">
                    @if (in_array($key, $switches, true))
                        <input type="hidden" name="{{ $key }}" value="0">
                        <label class="switch"><input type="checkbox" name="{{ $key }}" value="1" @checked($value === '1')> {{ $label }}</label>
                    @else
                        <label for="{{ $key }}">{{ $label }}</label>
                        @if ($key === 'hero_subtitle' || str_ends_with($key, '_map_embed') || str_ends_with($key, '_street_url'))
                            <textarea id="{{ $key }}" name="{{ $key }}">{{ $value }}</textarea>
                        @else
                            <input id="{{ $key }}" name="{{ $key }}" value="{{ $value }}">
                        @endif
                    @endif
                    @if (str_ends_with($group, '_map') && \Illuminate\Support\Facades\Lang::has($help))<div class="help">{{ __($help) }}</div>@endif
                    @error($key)<div class="err">{{ $message }}</div>@enderror
                </div>
                @if (in_array($key, \App\Models\Setting::TRANSLATABLE, true))
                    <div class="field">
                        <label for="{{ $key }}_en">{{ $label }} — {{ __('admin.settings.en_label') }}</label>
                        <input id="{{ $key }}_en" name="en[{{ $key }}]" value="{{ old('en.'.$key, $englishValues[$key] ?? '') }}" placeholder="{{ \App\Models\Setting::DEFAULTS_EN[$key] ?? '' }}">
                        <div class="help">{{ __('admin.settings.en_default_help') }}</div>
                        @error('en.'.$key)<div class="err">{{ $message }}</div>@enderror
                    </div>
                @endif
            @endforeach
            <div><button class="btn btn-primary">{{ __('admin.crud.save') }}</button></div>
        </section>
    @endforeach
</form>

<section class="card form settings-section" id="telegram">
    <div>
        <h2>{{ __('admin.telegram.title') }}</h2>
        <p class="muted">{{ __('admin.telegram.intro') }}</p>
    </div>
    @if (session('telegram_section') && (session('success') || session('error')))
        <div @class(['alert', 'alert-success' => session('success'), 'alert-error' => session('error')]) style="margin:0" role="status">{{ session('success') ?? session('error') }}</div>
    @endif
    <ol class="steps">
        @foreach (__('admin.telegram.steps') as $step)<li>{{ $step }}</li>@endforeach
    </ol>
    <form method="POST" action="{{ route('admin.settings.telegram.update') }}" class="form">
        @csrf @method('PUT')
        <div class="field">
            <input type="hidden" name="telegram_enabled" value="0">
            <label class="switch"><input type="checkbox" name="telegram_enabled" value="1" @checked(old('telegram_enabled', $telegram['enabled'] ? '1' : '0') === '1')> {{ __('admin.telegram.enabled') }}</label>
        </div>
        <div class="field">
            <label for="telegram_bot_token">{{ __('admin.telegram.token') }}</label>
            <input id="telegram_bot_token" type="password" name="telegram_bot_token" autocomplete="new-password" placeholder="{{ $telegram['has_token'] ? __('admin.telegram.token_kept') : '123456789:AA…' }}">
            <div class="help">{{ __('admin.telegram.token_help') }}</div>
            @error('telegram_bot_token')<div class="err">{{ $message }}</div>@enderror
        </div>
        @if ($telegram['has_stored_token'])
            <label class="switch"><input type="checkbox" name="remove_token" value="1"> {{ __('admin.telegram.remove_token') }}</label>
        @endif
        <div class="field">
            <label for="telegram_chat_id">{{ __('admin.telegram.chat') }}</label>
            <input id="telegram_chat_id" name="telegram_chat_id" value="{{ old('telegram_chat_id', $telegram['chat_id']) }}" placeholder="-1001234567890">
            <div class="help">{{ __('admin.telegram.chat_help') }}</div>
            @error('telegram_chat_id')<div class="err">{{ $message }}</div>@enderror
        </div>
        <div><button class="btn btn-primary">{{ __('admin.crud.save') }}</button></div>
    </form>

    <div class="actions" style="justify-content:flex-start;flex-wrap:wrap">
        <form method="POST" action="{{ route('admin.settings.telegram.detect') }}">@csrf<button class="btn btn-light" @disabled(! $telegram['has_token'])>{{ __('admin.telegram.detect') }}</button></form>
        <form method="POST" action="{{ route('admin.settings.telegram.test') }}">@csrf<button class="btn btn-light" @disabled(! $telegram['configured'])>{{ __('admin.telegram.test') }}</button></form>
    </div>

    @if (session('telegram_chats'))
        <div class="offer-list">
            @foreach (session('telegram_chats') as $chat)
                <form method="POST" action="{{ route('admin.settings.telegram.update') }}" class="offer-row">
                    @csrf @method('PUT')
                    <input type="hidden" name="telegram_chat_id" value="{{ $chat['id'] }}">
                    <div class="offer-main"><b>{{ $chat['title'] }}</b><span class="muted">{{ __('admin.telegram.types.'.$chat['type']) }} · {{ $chat['id'] }}</span></div>
                    <button class="btn btn-dark btn-sm">{{ __('admin.telegram.use_chat') }}</button>
                </form>
            @endforeach
        </div>
    @endif
</section>
@endsection
