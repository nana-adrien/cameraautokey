@extends('layouts.admin')
@section('title', $user->exists ? __('admin.users.edit') : __('admin.users.invite_title'))

@section('content')
@php $isSelf = $user->is(auth()->user()); @endphp
<div class="page-head">
    <div><a href="{{ route('admin.users.index') }}" class="muted"><i class="fas fa-arrow-left" aria-hidden="true"></i> {{ __('admin.layout.users') }}</a><h1 style="margin-top:6px">{{ $user->exists ? __('admin.users.edit') : __('admin.users.invite_title') }}</h1></div>
</div>
<form method="POST" action="{{ $user->exists ? route('admin.users.update', $user) : route('admin.users.store') }}" class="card form" data-drawer-form>
    @csrf
    @if ($user->exists) @method('PUT') @endif
    <div class="field">
        <label for="name">{{ __('admin.users.name') }}</label>
        <input id="name" name="name" value="{{ old('name', $user->name) }}" required>
        @error('name')<div class="err">{{ $message }}</div>@enderror
    </div>
    <div class="field">
        <label for="email">{{ __('admin.users.email') }}</label>
        <input id="email" type="email" name="email" value="{{ old('email', $user->pending_email ?? $user->email) }}" required>
        <div class="help">{{ $user->hasVerifiedEmail() ? __('admin.users.email_change_help', ['email' => $user->email]) : __('admin.users.invite_help') }}</div>
        @error('email')<div class="err">{{ $message }}</div>@enderror
    </div>
    @if ($isSelf)
        <p class="muted" style="margin:0">{{ __('admin.users.self_help') }}</p>
    @else
        <div class="field">
            <label for="role">{{ __('admin.users.role') }}</label>
            <select id="role" name="role">
                @foreach (\App\Models\User::ROLES as $role)
                    <option value="{{ $role }}" @selected(old('role', $user->role) === $role)>{{ __("admin.users.roles.$role") }}</option>
                @endforeach
            </select>
            <div class="help">{{ __('admin.users.role_help') }}</div>
            @error('role')<div class="err">{{ $message }}</div>@enderror
        </div>
        @if ($user->exists)
            <div class="field">
                <label class="switch"><input type="checkbox" name="is_active" value="1" @checked($errors->any() ? old('is_active') : $user->is_active)> {{ __('admin.users.is_active') }}</label>
                <div class="help">{{ __('admin.users.is_active_help') }}</div>
            </div>
        @endif
    @endif
    <div class="actions" style="justify-content:flex-start">
        <button class="btn btn-primary">{{ $user->exists ? __('admin.crud.save') : __('admin.users.send_invitation') }}</button>
        <a data-drawer-close href="{{ route('admin.users.index') }}" class="btn btn-light">{{ __('admin.crud.cancel') }}</a>
    </div>
</form>
@endsection
