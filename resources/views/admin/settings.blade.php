@extends('layouts.admin')
@section('title', 'Paramètres')

@section('content')
<div class="page-head"><h1>Paramètres du site</h1></div>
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
                <label for="{{ $key }}_en">{{ $label }} — anglais</label>
                <input id="{{ $key }}_en" name="en[{{ $key }}]" value="{{ old('en.'.$key, $englishValues[$key] ?? '') }}" placeholder="{{ \App\Models\Setting::DEFAULTS_EN[$key] ?? '' }}">
                <div class="help">Laisser vide pour utiliser la traduction par défaut (affichée en gris).</div>
                @error('en.'.$key)<div class="err">{{ $message }}</div>@enderror
            </div>
        @endif
    @endforeach
    <div><button class="btn btn-primary">Enregistrer</button></div>
</form>
@endsection
