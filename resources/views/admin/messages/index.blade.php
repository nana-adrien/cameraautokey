@extends('layouts.admin')
@section('title', __('admin.layout.messages'))

@section('content')
<div class="page-head"><h1>{{ __('admin.messages.heading') }}</h1></div>
<div class="tabs">
    <a href="{{ route('admin.messages.index') }}" @class(['active' => ! request('type')])>{{ __('admin.crud.all') }}</a>
    @foreach (__('common.orders.message_types') as $key => $label)
        <a href="{{ route('admin.messages.index', ['type' => $key]) }}" @class(['active' => request('type') === $key])>{{ $label }}</a>
    @endforeach
</div>
<div class="table-wrap">
    <table>
        <thead><tr><th>{{ __('admin.messages.type') }}</th><th>{{ __('admin.messages.sender') }}</th><th>{{ __('admin.messages.subject') }}</th><th>{{ __('admin.orders.date') }}</th><th></th></tr></thead>
        <tbody>
        @forelse ($messages as $m)
            <tr @class(['unread' => ! $m->read_at])>
                <td>{{ $m->typeLabel() }}@if ($m->mailbox)<div class="muted" style="font-size:.8rem">{{ __('admin.settings.sections.'.$m->mailbox) }}</div>@endif</td>
                <td>{{ $m->name }}<div class="muted" style="font-size:.8rem">{{ $m->email }}</div></td>
                <td>{{ $m->subject ?: \Illuminate\Support\Str::limit($m->message, 70) }}</td>
                <td class="muted">{{ $m->created_at->format('d/m/Y H:i') }}</td>
                <td class="actions"><a href="{{ route('admin.messages.show', $m) }}" class="btn btn-light btn-sm">{{ __('admin.messages.read') }}</a><a href="{{ route('admin.messages.pdf', $m) }}" class="btn btn-light btn-sm">{{ __('admin.orders.pdf') }}</a></td>
            </tr>
        @empty
            <x-empty-row cols="5" icon="envelope-open" :title="__('admin.empty.messages')" :text="__('admin.empty.messages_text')" />
        @endforelse
        </tbody>
    </table>
</div>
{{ $messages->links() }}
@endsection
