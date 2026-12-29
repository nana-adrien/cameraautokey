@extends('layouts.admin')
@section('title', __('admin.telegram.title').' · '.__('admin.layout.settings'))

@section('content')
<div class="page-head"><h1>{{ __('admin.telegram.title') }}</h1></div>
@include('admin.settings.nav')
<section class="card form settings-section" id="telegram">
    <div>
        <h2>{{ __('admin.telegram.title') }}</h2>
        <p class="muted">{{ __('admin.telegram.intro') }}</p>
    </div>
    <ol class="steps">
        @foreach (__('admin.telegram.steps') as $step)<li>{{ $step }}</li>@endforeach
    </ol>
    <div>
        <dl class="dl">
            <dt>{{ __('admin.telegram.enabled') }}</dt><dd>{{ $telegram['enabled'] ? __('admin.crud.yes') : __('admin.crud.no') }}</dd>
            <dt>{{ __('admin.telegram.token') }}</dt><dd>{{ $telegram['has_token'] ? __('admin.crud.token_saved') : __('admin.crud.not_set') }}</dd>
            <dt>{{ __('admin.telegram.chat') }}</dt><dd>{{ $telegram['chat_id'] ?: __('admin.crud.not_set') }}</dd>
        </dl>
    </div>
    <div><button type="button" class="btn btn-light btn-sm" data-drawer-open="edit-telegram"><i class="fas fa-pen" aria-hidden="true"></i> {{ __('admin.crud.edit') }}</button></div>

    <div class="actions" style="justify-content:flex-start;flex-wrap:wrap">
        <form method="POST" action="{{ route('admin.settings.telegram.detect') }}">@csrf<button class="btn btn-light" @disabled(! $telegram['has_token'])>{{ __('admin.telegram.detect') }}</button></form>
        <form method="POST" action="{{ route('admin.settings.telegram.test') }}">@csrf<button class="btn btn-light" @disabled(! $telegram['configured'])>{{ __('admin.telegram.test') }}</button></form>
    </div>

    @if (session('telegram_chats'))
        <div class="offer-list">
            @foreach (session('telegram_chats') as $chat)
                <form method="POST" action="{{ route('admin.settings.telegram.update') }}" class="offer-row">
                    @csrf @method('PUT')
                    <input type="hidden" name="telegram_chat_id" value="{{ $chat['id'] }}">
                    <div class="offer-main"><b>{{ $chat['title'] }}</b><span class="muted">{{ __('admin.telegram.types.'.$chat['type']) }} · {{ $chat['id'] }}</span></div>
                    <button class="btn btn-dark btn-sm">{{ __('admin.telegram.use_chat') }}</button>
                </form>
            @endforeach
        </div>
    @endif
</section>

<x-drawer id="edit-telegram" :title="__('admin.telegram.title')">
    <form method="POST" action="{{ route('admin.settings.telegram.update') }}" class="form">
        @csrf @method('PUT')
        <div class="field">
            <input type="hidden" name="telegram_enabled" value="0">
            <label class="switch"><input type="checkbox" name="telegram_enabled" value="1" @checked(old('telegram_enabled', $telegram['enabled'] ? '1' : '0') === '1')> {{ __('admin.telegram.enabled') }}</label>
        </div>
        <div class="field">
            <label for="telegram_bot_token">{{ __('admin.telegram.token') }}</label>
            <input id="telegram_bot_token" type="password" name="telegram_bot_token" autocomplete="new-password" placeholder="{{ $telegram['has_token'] ? __('admin.telegram.token_kept') : '123456789:AA…' }}">
            <div class="help">{{ __('admin.telegram.token_help') }}</div>
            @error('telegram_bot_token')<div class="err">{{ $message }}</div>@enderror
        </div>
        @if ($telegram['has_stored_token'])
            <label class="switch"><input type="checkbox" name="remove_token" value="1"> {{ __('admin.telegram.remove_token') }}</label>
        @endif
        <div class="field">
            <label for="telegram_chat_id">{{ __('admin.telegram.chat') }}</label>
            <input id="telegram_chat_id" name="telegram_chat_id" value="{{ old('telegram_chat_id', $telegram['chat_id']) }}" placeholder="-1001234567890">
            <div class="help">{{ __('admin.telegram.chat_help') }}</div>
            @error('telegram_chat_id')<div class="err">{{ $message }}</div>@enderror
        </div>
        <div><button class="btn btn-primary">{{ __('admin.crud.save') }}</button></div>
    </form>
</x-drawer>
@endsection
