@extends('layouts.admin')
@section('title', __('admin.layout.settings'))

@section('content')
<div class="page-head"><h1>{{ __('admin.settings.heading') }}</h1></div>
<form method="POST" action="{{ route('admin.settings.update') }}" class="card form">
    @csrf @method('PUT')
    @foreach ($labels as $key => $label)
        <div class="field">
            <label for="{{ $key }}">{{ $label }}</label>
            @if (str_starts_with($key, 'hero_subtitle'))
                <textarea id="{{ $key }}" name="{{ $key }}">{{ old($key, $values[$key] ?? '') }}</textarea>
            @else
                <input id="{{ $key }}" name="{{ $key }}" value="{{ old($key, $values[$key] ?? '') }}">
            @endif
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
</form>
@endsection
