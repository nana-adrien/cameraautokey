@extends('layouts.admin')
@section('title', __('admin.layout.users'))

@section('content')
<div class="page-head">
    <div><h1>{{ __('admin.layout.users') }}</h1><p class="muted" style="margin:6px 0 0">{{ __('admin.users.intro') }}</p></div>
    <a data-drawer-link href="{{ route('admin.users.create') }}" class="btn btn-primary"><i class="fas fa-plus" aria-hidden="true"></i> {{ __('admin.users.invite') }}</a>
</div>
@if ($mailIsSimulated)
    <div class="alert alert-error">{{ __('admin.users.mail_simulated') }}</div>
@endif
<div class="table-wrap">
    <table>
        <thead><tr>
            <th>{{ __('admin.users.name') }}</th><th>{{ __('admin.users.email') }}</th><th>{{ __('admin.users.role') }}</th>
            <th>{{ __('admin.users.status') }}</th><th>{{ __('admin.users.last_login') }}</th><th></th>
        </tr></thead>
        <tbody>
        @foreach ($users as $user)
            @php $status = $user->status(); @endphp
            <tr>
                <td><b>{{ $user->name }}</b> @if ($user->is(auth()->user()))<span class="pill pill-gray">{{ __('admin.users.you') }}</span>@endif</td>
                <td>{{ $user->email }}
                    @if ($user->pending_email)<div class="muted" style="font-size:.8rem">{{ __('admin.users.pending', ['email' => $user->pending_email]) }}</div>@endif
                </td>
                <td>{{ __('admin.users.roles.'.$user->role) }}</td>
                <td><span @class(['pill', 'pill-green' => $status === 'active', 'pill-amber' => $status === 'invited', 'pill-gray' => $status === 'disabled'])>{{ __('admin.users.statuses.'.$status) }}</span></td>
                <td class="muted">{{ $user->last_login_at?->format(__('admin.layout.datetime_format')) ?? '—' }}</td>
                <td><div class="actions" style="flex-wrap:wrap">
                    @if ($status === 'invited' || ($status === 'active' && $user->pending_email))
                        <form method="POST" action="{{ route('admin.users.resend', $user) }}">@csrf<button class="btn btn-light btn-sm">{{ __('admin.users.resend') }}</button></form>
                    @endif
                    <a data-drawer-link href="{{ route('admin.users.edit', $user) }}" class="btn btn-light btn-sm"><i class="fas fa-pen" aria-hidden="true"></i> {{ __('admin.crud.edit') }}</a>
                    @unless ($user->is(auth()->user()))
                        <form method="POST" action="{{ route('admin.users.destroy', $user) }}" data-confirm="{{ __('admin.users.delete_confirm', ['name' => $user->name]) }}">
                            @csrf @method('DELETE')
                            <button class="btn btn-danger btn-sm"><i class="fas fa-trash-alt" aria-hidden="true"></i> {{ __('admin.crud.delete') }}</button>
                        </form>
                    @endunless
                </div></td>
            </tr>
        @endforeach
        </tbody>
    </table>
</div>
{{ $users->links() }}
@endsection
