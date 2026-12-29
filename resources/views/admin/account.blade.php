@extends('layouts.admin')
@section('title', __('admin.layout.account'))

@section('content')
<div class="page-head"><h1>{{ __('admin.layout.account') }}</h1></div>
<div class="card" style="max-width:760px">
    <div class="card-title">{{ auth()->user()->name }} <button type="button" class="btn btn-light btn-sm" data-drawer-open="edit-account"><i class="fas fa-pen" aria-hidden="true"></i> {{ __('admin.crud.edit') }}</button></div>
    <dl class="dl">
        <dt>{{ __('admin.users.name') }}</dt><dd>{{ auth()->user()->name }}</dd>
        <dt>{{ __('admin.users.email') }}</dt><dd>{{ auth()->user()->email }}</dd>
        <dt>{{ __('admin.users.role') }}</dt><dd>{{ __('admin.users.roles.'.auth()->user()->role) }}</dd>
    </dl>
</div>

<x-drawer id="edit-account" :title="__('admin.layout.account')">
<form method="POST" action="{{ route('admin.account.update') }}" class="form">
    @csrf @method('PUT')
    <div class="field">
        <label for="name">{{ __('admin.users.name') }}</label>
        <input id="name" name="name" value="{{ old('name', auth()->user()->name) }}" required autocomplete="name">
        @error('name')<div class="err">{{ $message }}</div>@enderror
    </div>
    <div class="field">
        <label for="current_password">{{ __('admin.account.current_password') }}</label>
        <input id="current_password" type="password" name="current_password" autocomplete="current-password">
        <div class="help">{{ __('admin.account.current_password_help') }}</div>
        @error('current_password')<div class="err">{{ $message }}</div>@enderror
    </div>
    <div class="field">
        <label for="password">{{ __('admin.account.new_password') }}</label>
        <input id="password" type="password" name="password" autocomplete="new-password">
        <div class="help">{{ __('admin.account.password_help') }}</div>
        @error('password')<div class="err">{{ $message }}</div>@enderror
    </div>
    <div class="field">
        <label for="password_confirmation">{{ __('admin.account.confirm_password') }}</label>
        <input id="password_confirmation" type="password" name="password_confirmation" autocomplete="new-password">
    </div>
    <div><button class="btn btn-primary">{{ __('admin.crud.save') }}</button></div>
</form>
</x-drawer>
@endsection
