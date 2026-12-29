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
                    <label for="{{ $key }}">{{ $label }}</label>
                    @if ($key === 'hero_subtitle')
                        <textarea id="{{ $key }}" name="{{ $key }}">{{ $value }}</textarea>
                    @else
                        <input id="{{ $key }}" name="{{ $key }}" value="{{ $value }}">
                    @endif
                    @if (\Illuminate\Support\Facades\Lang::has($help))<div class="help">{{ __($help) }}</div>@endif
                    @error($key)<div class="err">{{ $message }}</div>@enderror
                    @php $preview = match ($key) { $section.'_place' => $maps['map'], $section.'_street_url' => $maps['street'], default => null }; @endphp
                    @if ($preview)<iframe class="map-preview" src="{{ $preview }}" title="{{ __('admin.settings.preview', ['label' => $label]) }}" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>@endif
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
