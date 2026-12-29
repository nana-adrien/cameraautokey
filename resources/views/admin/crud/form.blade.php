@extends('layouts.admin')
@section('title', ($record->exists ? __('admin.crud.edit') : __('admin.crud.create')).' · '.$title)

@section('content')
<div class="page-head">
    <div><a href="{{ route("admin.$routeName.index") }}" class="muted"><i class="fas fa-arrow-left" aria-hidden="true"></i> {{ $title }}</a><h1 style="margin-top:6px">{{ $record->exists ? __('admin.crud.edit') : __('admin.crud.create') }} : {{ $singular }}</h1></div>
</div>
<form method="POST" action="{{ $record->exists ? route("admin.$routeName.update", $record->id) : route("admin.$routeName.store") }}" class="card form" data-drawer-form @if (count($steps) > 1) data-steps="{{ json_encode(__('common.steps')) }}" @if ($record->exists) data-steps-free @endif @endif>
    @csrf
    @if ($record->exists) @method('PUT') @endif

    @foreach ($steps as $step => $names)
    @if ($step)<fieldset data-step="{{ __('admin.steps.'.$step) }}">@endif
    @foreach ($names as $name)
        @php $field = $fields[$name]; $isRequired = in_array('required', $field['rules'], true); $value = old($name, $record->{$name}); @endphp
        <div class="field">
            @if ($field['type'] === 'checkbox')
                <label class="switch"><input type="checkbox" name="{{ $name }}" value="1" @checked($record->exists ? $value : old($name, true))> {{ $field['label'] }}</label>
            @else
                <label for="{{ $name }}">{{ $field['label'] }}</label>
                @if ($field['type'] === 'textarea')
                    <textarea id="{{ $name }}" name="{{ $name }}" @required($isRequired)>{{ $value }}</textarea>
                @elseif ($field['type'] === 'select')
                    <select id="{{ $name }}" name="{{ $name }}">
                        @foreach ($field['options'] as $key => $label)
                            <option value="{{ $key }}" @selected($value === $key)>{{ $label }}</option>
                        @endforeach
                    </select>
                @else
                    <input id="{{ $name }}" type="{{ $field['type'] }}" name="{{ $name }}" value="{{ $value }}" @required($isRequired)>
                @endif
            @endif
            @isset($field['help'])<div class="help">{{ $field['help'] }}</div>@endisset
            @error($name)<div class="err">{{ $message }}</div>@enderror
        </div>
    @endforeach
    @if ($step)</fieldset>@endif
    @endforeach

    <div class="actions" style="justify-content:flex-start">
        <button class="btn btn-primary">{{ __('admin.crud.save') }}</button>
        <a data-drawer-close href="{{ route("admin.$routeName.index") }}" class="btn btn-light">{{ __('admin.crud.cancel') }}</a>
    </div>
</form>
@endsection
