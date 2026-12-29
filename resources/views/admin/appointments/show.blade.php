@extends('layouts.admin')
@section('title', __('admin.appointments.title_of', ['name' => $appointment->name]))

@section('content')
<div class="page-head">
    <div><a href="{{ route('admin.appointments.index') }}" class="muted"><i class="fas fa-arrow-left" aria-hidden="true"></i> {{ __('admin.appointments.back') }}</a><h1 style="margin-top:6px">{{ $appointment->name }}</h1></div>
    <div class="actions">
        <a href="tel:{{ preg_replace('/[^\d+]/', '', $appointment->phone) }}" class="btn btn-dark"><i class="fas fa-phone" aria-hidden="true"></i> {{ __('admin.appointments.call') }}</a>
        @if ($appointment->email)<a href="mailto:{{ $appointment->email }}" class="btn btn-light"><i class="fas fa-reply" aria-hidden="true"></i> {{ __('admin.messages.reply') }}</a>@endif
        <form method="POST" action="{{ route('admin.appointments.destroy', $appointment) }}" data-confirm="{{ __('admin.appointments.delete_confirm') }}">@csrf @method('DELETE')<button class="btn btn-danger"><i class="fas fa-trash-alt" aria-hidden="true"></i> {{ __('admin.crud.delete') }}</button></form>
    </div>
</div>
<div class="card">
    <div class="card-title">{{ __('admin.appointments.status_label') }} : {{ $appointment->statusLabel() }} <button type="button" class="btn btn-light btn-sm" data-drawer-open="edit-status"><i class="fas fa-pen" aria-hidden="true"></i> {{ __('admin.crud.edit') }}</button></div>
    <dl class="dl" style="margin-bottom:18px">
        <dt>{{ __('admin.orders.phone') }}</dt><dd>{{ $appointment->phone }}</dd>
        <dt>{{ __('admin.orders.email') }}</dt><dd>{{ $appointment->email ?: '—' }}</dd>
        <dt>{{ __('admin.appointments.vehicle') }}</dt><dd>{{ $appointment->vehicleLabel() }}</dd>
        <dt>{{ __('admin.appointments.service') }}</dt><dd>{{ $appointment->serviceLabel() ?? '—' }}</dd>
        <dt>{{ __('admin.appointments.slot') }}</dt><dd>{{ $appointment->slotLabel() ?? '—' }}</dd>
        <dt>{{ __('admin.appointments.received') }}</dt><dd>{{ $appointment->created_at->format(__('admin.layout.datetime_format')) }}</dd>
    </dl>
    @if ($appointment->message)
        <div style="white-space:pre-line;background:var(--bg);padding:16px;border-radius:10px;margin-bottom:18px">{{ $appointment->message }}</div>
    @endif
</div>

<x-drawer id="edit-status" :title="__('admin.appointments.status_label')">
    <form method="POST" action="{{ route('admin.appointments.update', $appointment) }}" class="form">
        @csrf @method('PUT')
        <div class="field">
            <label for="status">{{ __('admin.appointments.status_label') }}</label>
            <select id="status" name="status">
                @foreach (\App\Models\Appointment::STATUSES as $status)
                    <option value="{{ $status }}" @selected($appointment->status === $status)>{{ __("common.appointments.statuses.$status") }}</option>
                @endforeach
            </select>
        </div>
        <button class="btn btn-primary">{{ __('admin.crud.save') }}</button>
    </form>
</x-drawer>
@endsection
