@extends('layouts.admin')
@section('title', __('admin.messages.title_of', ['name' => $message->name]))

@section('content')
<div class="page-head">
    <div><a href="{{ route('admin.messages.index') }}" class="muted"><i class="fas fa-arrow-left" aria-hidden="true"></i> {{ __('admin.messages.back') }}</a><h1 style="margin-top:6px">{{ $message->subject ?: $message->typeLabel() }}</h1></div>
    <div class="actions">
        <a href="mailto:{{ $message->email }}" class="btn btn-dark"><i class="fas fa-reply" aria-hidden="true"></i> {{ __('admin.messages.reply') }}</a>
        <a href="{{ route('admin.messages.pdf', $message) }}" class="btn btn-light"><i class="fas fa-download" aria-hidden="true"></i> {{ __('admin.orders.download') }}</a>
        <form method="POST" action="{{ route('admin.messages.destroy', $message) }}" data-confirm="{{ __('admin.messages.delete_confirm') }}">@csrf @method('DELETE')<button class="btn btn-danger"><i class="fas fa-trash-alt" aria-hidden="true"></i> {{ __('admin.crud.delete') }}</button></form>
    </div>
</div>
<div class="card">
    <dl class="dl" style="margin-bottom:18px">
        <dt>{{ __('admin.messages.type') }}</dt><dd>{{ $message->typeLabel() }}</dd>
        @if ($message->mailbox)<dt>{{ __('admin.messages.mailbox') }}</dt><dd>{{ __('admin.settings.sections.'.$message->mailbox) }}</dd>@endif
        <dt>{{ __('admin.orders.name') }}</dt><dd>{{ $message->name }}</dd>
        <dt>{{ __('admin.orders.email') }}</dt><dd>{{ $message->email }}</dd>
        <dt>{{ __('admin.orders.phone') }}</dt><dd>{{ $message->phone ?: '—' }}</dd>
        @if ($message->company)<dt>{{ __('admin.messages.company') }}</dt><dd>{{ $message->company }}</dd>@endif
        <dt>{{ __('admin.messages.received') }}</dt><dd>{{ $message->created_at->format(__('admin.layout.datetime_format')) }}</dd>
    </dl>
    <div style="white-space:pre-line;background:var(--bg);padding:16px;border-radius:10px">{{ $message->message }}</div>
</div>
@endsection
