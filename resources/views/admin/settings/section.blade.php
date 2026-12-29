@extends('layouts.admin')
@section('title', __("admin.settings.sections.$section").' · '.__('admin.layout.settings'))

@section('content')
<div class="page-head"><h1>{{ __("admin.settings.sections.$section") }}</h1></div>
@include('admin.settings.nav')
@foreach ($groups as $group => $keys)
    <section class="card settings-section" id="{{ $group }}">
        <div class="card-title">
            <div>
                <h2>{{ __("admin.settings.groups.$group.title") }}</h2>
                <p class="muted" style="font-family:'DM Sans',sans-serif;font-weight:400">{{ __("admin.settings.groups.$group.help") }}</p>
            </div>
            <button type="button" class="btn btn-light btn-sm" data-drawer-open="edit-{{ $group }}"><i class="fas fa-pen" aria-hidden="true"></i> {{ __('admin.crud.edit') }}</button>
        </div>
        <dl class="dl">
            @foreach ($keys as $key)
                <dt>{{ __("admin.settings.labels.$key") }}</dt>
                <dd>
                    {{ ($values[$key] ?? '') ?: __('admin.crud.not_set') }}
                    @if (filled($englishValues[$key] ?? null))<div class="muted" style="font-weight:400">EN · {{ $englishValues[$key] }}</div>@endif
                    @php $preview = match ($key) { $section.'_place' => $maps['map'], $section.'_street_url' => $maps['street'], default => null }; @endphp
                    @if ($preview)<iframe class="map-preview" src="{{ $preview }}" title="{{ __('admin.settings.preview', ['label' => __("admin.settings.labels.$key")]) }}" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>@endif
                </dd>
            @endforeach
        </dl>
    </section>
    <x-drawer id="edit-{{ $group }}" :title="__('admin.settings.groups.'.$group.'.title')">
        <form method="POST" action="{{ route('admin.settings.update', $section) }}" class="form" @isset($steps[$group]) data-steps="{{ json_encode(__('common.steps')) }}" data-steps-free @endisset>
            @csrf @method('PUT')
            <input type="hidden" name="group" value="{{ $group }}">
            @foreach ($steps[$group] ?? ['' => $keys] as $step => $stepKeys)
            @if ($step)<fieldset data-step="{{ __('admin.steps.'.$step) }}">@endif
            @foreach ($stepKeys as $key)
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
            @if ($step)</fieldset>@endif
            @endforeach
            <div><button class="btn btn-primary">{{ __('admin.crud.save') }}</button></div>
        </form>
    </x-drawer>
@endforeach
@endsection
