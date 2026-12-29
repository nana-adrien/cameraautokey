@extends('layouts.admin')
@section('title', __("admin.settings.sections.$section").' · '.__('admin.layout.settings'))

@section('content')
<div class="page-head"><h1>{{ __("admin.settings.sections.$section") }}</h1></div>
@include('admin.settings.nav')
<form method="POST" action="{{ route('admin.settings.update', $section) }}" class="settings-form">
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
                    @if (\Illuminate\Support\Facades\Lang::has($help))<div class="help">{{ __($help) }}</div>@endif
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
@endsection
