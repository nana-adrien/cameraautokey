@extends('layouts.admin')
@section('title', $title)

@section('content')
<div class="page-head">
    <h1>{{ $title }}</h1>
    <a data-drawer-link href="{{ route("admin.$routeName.create") }}" class="btn btn-primary"><i class="fas fa-plus" aria-hidden="true"></i> {{ __('admin.crud.add') }}</a>
</div>
<form class="filters" method="GET">
    <input type="search" name="q" value="{{ request('q') }}" placeholder="{{ __('admin.crud.search') }}">
    <button class="btn btn-dark"><i class="fas fa-search" aria-hidden="true"></i> {{ __('admin.crud.search_button') }}</button>
</form>
<div class="table-wrap">
    <table>
        <thead><tr>@foreach ($columns as $label)<th>{{ $label }}</th>@endforeach<th></th></tr></thead>
        <tbody>
        @forelse ($records as $record)
            <tr>
                @foreach ($columns as $col => $label)
                    @php $val = $record->{$col}; $field = $fields[$col] ?? null; @endphp
                    <td>
                        @if (is_bool($val))
                            <span class="{{ $val ? 'yes' : 'no' }}"><i class="{{ $val ? 'fas fa-check-circle' : 'far fa-circle' }}" aria-hidden="true"></i> {{ $val ? __('admin.crud.yes') : __('admin.crud.no') }}</span>
                        @elseif ($field && $field['type'] === 'select')
                            {{ $field['options'][$val] ?? $val }}
                        @else
                            {{ \Illuminate\Support\Str::limit((string) $val, 60) }}
                        @endif
                    </td>
                @endforeach
                <td class="actions">
                    <a data-drawer-link href="{{ route("admin.$routeName.edit", $record->id) }}" class="btn btn-light btn-sm"><i class="fas fa-pen" aria-hidden="true"></i> {{ __('admin.crud.edit') }}</a>
                    <form method="POST" action="{{ route("admin.$routeName.destroy", $record->id) }}" data-confirm="{{ __('admin.crud.delete_confirm') }}">
                        @csrf @method('DELETE')
                        <button class="btn btn-danger btn-sm"><i class="fas fa-trash-alt" aria-hidden="true"></i> {{ __('admin.crud.delete') }}</button>
                    </form>
                </td>
            </tr>
        @empty
            <x-empty-row :cols="count($columns) + 1" icon="folder-open" :title="__('admin.empty.'.str_replace('-', '_', $routeName))" :text="__('admin.empty.'.str_replace('-', '_', $routeName).'_text')">
                <a data-drawer-link href="{{ route("admin.$routeName.create") }}" class="btn btn-primary btn-sm"><i class="fas fa-plus" aria-hidden="true"></i> {{ __('admin.crud.add') }}</a>
            </x-empty-row>
        @endforelse
        </tbody>
    </table>
</div>
{{ $records->links() }}
@endsection
