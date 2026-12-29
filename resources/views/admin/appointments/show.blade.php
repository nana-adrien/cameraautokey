@extends('layouts.admin')
@section('title', __('admin.appointments.title_of', ['name' => $appointment->name]))

@section('content')
<div class="page-head">
    <div><a href="{{ route('admin.appointments.index') }}" class="muted">{{ __('admin.appointments.back') }}</a><h1 style="margin-top:6px">{{ $appointment->name }}</h1></div>
    <div class="actions">
        <a href="tel:{{ preg_replace('/[^\d+]/', '', $appointment->phone) }}" class="btn btn-dark">{{ __('admin.appointments.call') }}</a>
        @if ($appointment->email)<a href="mailto:{{ $appointment->email }}" class="btn btn-light">{{ __('admin.messages.reply') }}</a>@endif
        <form method="POST" action="{{ route('admin.appointments.destroy', $appointment) }}" onsubmit="return confirm({{ \Illuminate\Support\Js::from(__('admin.appointments.delete_confirm')) }})">@csrf @method('DELETE')<button class="btn btn-danger">{{ __('admin.crud.delete') }}</button></form>
    </div>
</div>
<div class="card">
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
    <form method="POST" action="{{ route('admin.appointments.update', $appointment) }}" class="form" style="display:flex;gap:12px;align-items:flex-end;flex-wrap:wrap">
        @csrf @method('PUT')
        <div class="field" style="margin:0;min-width:220px">
            <label for="status">{{ __('admin.appointments.status_label') }}</label>
            <select id="status" name="status">
                @foreach (\App\Models\Appointment::STATUSES as $status)
                    <option value="{{ $status }}" @selected($appointment->status === $status)>{{ __("common.appointments.statuses.$status") }}</option>
                @endforeach
            </select>
        </div>
        <button class="btn btn-primary">{{ __('admin.crud.save') }}</button>
    </form>
</div>
@endsection
