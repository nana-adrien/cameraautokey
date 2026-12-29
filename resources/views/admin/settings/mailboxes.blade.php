@extends('layouts.admin')
@section('title', __('admin.mailboxes.title').' · '.__('admin.layout.settings'))

@section('content')
<div class="page-head">
    <h1>{{ __('admin.mailboxes.title') }}</h1>
    <form method="POST" action="{{ route('admin.settings.mailboxes.sync') }}">@csrf<button class="btn btn-dark" @disabled(! collect($mailboxes)->contains('configured', true))>{{ __('admin.mailboxes.sync') }}</button></form>
</div>
@include('admin.settings.nav')
<section class="card form settings-section">
    <p class="muted">{{ __('admin.mailboxes.intro') }}</p>
    <ol class="steps">
        @foreach (__('admin.mailboxes.steps') as $step)<li>{{ $step }}</li>@endforeach
    </ol>
</section>
@foreach ($mailboxes as $mailbox => $box)
    @php $failed = old('mailbox') === $mailbox; @endphp
    <section class="card form settings-section" id="mailbox-{{ $mailbox }}">
        <div>
            <h2>{{ __("admin.settings.sections.$mailbox") }}</h2>
            @if (! $box['configured'])
                <span class="pill pill-gray">{{ __('admin.mailboxes.status.missing') }}</span>
            @elseif ($box['error'])
                <span class="pill pill-red">{{ __('admin.mailboxes.status.error') }}</span> <span class="muted">{{ $box['error'] }}</span>
            @elseif ($box['checked_at'])
                <span class="pill pill-green">{{ __('admin.mailboxes.status.ok') }}</span> <span class="muted">{{ __('admin.mailboxes.checked', ['time' => $box['checked_at']->diffForHumans()]) }}</span>
            @else
                <span class="pill pill-amber">{{ __('admin.mailboxes.status.waiting') }}</span>
            @endif
        </div>
        <dl class="dl">
            <dt>{{ __('admin.mailboxes.address') }}</dt><dd>{{ $box['address'] ?: __('admin.crud.not_set') }}</dd>
            <dt>{{ __('admin.mailboxes.password') }}</dt><dd>{{ $box['has_password'] ? __('admin.crud.password_saved') : __('admin.crud.not_set') }}</dd>
            <dt>{{ __('admin.mailboxes.host') }}</dt><dd>{{ $box['host'] ?: __('admin.crud.not_set') }}</dd>
        </dl>
        <div><button type="button" class="btn btn-light btn-sm" data-drawer-open="edit-mailbox-{{ $mailbox }}"><i class="fas fa-pen" aria-hidden="true"></i> {{ __('admin.crud.edit') }}</button></div>
    </section>
    <x-drawer id="edit-mailbox-{{ $mailbox }}" :title="__('admin.mailboxes.title').' · '.__('admin.settings.sections.'.$mailbox)">
    <form method="POST" action="{{ route('admin.settings.mailboxes.update', $mailbox) }}" class="form">
        @csrf @method('PUT')
        <input type="hidden" name="mailbox" value="{{ $mailbox }}">
        <div class="field">
            <label for="{{ $mailbox }}_address">{{ __('admin.mailboxes.address') }}</label>
            <input id="{{ $mailbox }}_address" type="email" name="address" value="{{ $failed ? old('address') : $box['address'] }}" autocomplete="off">
            <div class="help">{{ __('admin.mailboxes.address_help') }}</div>
            @if ($failed) @error('address')<div class="err">{{ $message }}</div>@enderror @endif
        </div>
        <div class="field">
            <label for="{{ $mailbox }}_password">{{ __('admin.mailboxes.password') }}</label>
            <input id="{{ $mailbox }}_password" type="password" name="password" autocomplete="new-password" placeholder="{{ $box['has_password'] ? __('admin.mailboxes.password_kept') : 'abcd efgh ijkl mnop' }}">
            <div class="help">{{ __('admin.mailboxes.password_help') }}</div>
            @if ($failed) @error('password')<div class="err">{{ $message }}</div>@enderror @endif
        </div>
        @if ($box['has_stored_password'])
            <label class="switch"><input type="checkbox" name="remove_password" value="1"> {{ __('admin.mailboxes.remove_password') }}</label>
        @endif
        <div class="field">
            <label for="{{ $mailbox }}_host">{{ __('admin.mailboxes.host') }}</label>
            <input id="{{ $mailbox }}_host" name="host" value="{{ $failed ? old('host') : $box['host'] }}" placeholder="imap.gmail.com">
            <div class="help">{{ __('admin.mailboxes.host_help') }}</div>
            @if ($failed) @error('host')<div class="err">{{ $message }}</div>@enderror @endif
        </div>
        <div><button class="btn btn-primary">{{ __('admin.crud.save') }}</button></div>
    </form>
    </x-drawer>
@endforeach
@endsection
