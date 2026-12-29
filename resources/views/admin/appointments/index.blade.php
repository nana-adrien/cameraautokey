@extends('layouts.admin')
@section('title', __('admin.layout.appointments'))

@section('content')
<div class="page-head"><h1>{{ __('admin.appointments.heading') }}</h1></div>
<div class="tabs">
    <a href="{{ route('admin.appointments.index') }}" @class(['active' => ! request('status')])>{{ __('admin.crud.all') }} ({{ $counts->sum() }})</a>
    @foreach (\App\Models\Appointment::STATUSES as $status)
        <a href="{{ route('admin.appointments.index', ['status' => $status]) }}" @class(['active' => request('status') === $status])>{{ __("common.appointments.statuses.$status") }} ({{ $counts[$status] ?? 0 }})</a>
    @endforeach
</div>
<div class="table-wrap">
    <table>
        <thead><tr><th>{{ __('admin.appointments.client') }}</th><th>{{ __('admin.appointments.vehicle') }}</th><th>{{ __('admin.appointments.slot') }}</th><th>{{ __('admin.orders.status') }}</th><th>{{ __('admin.appointments.received') }}</th><th></th></tr></thead>
        <tbody>
        @forelse ($appointments as $a)
            <tr @class(['unread' => ! $a->read_at])>
                <td>{{ $a->name }}<div class="muted" style="font-size:.8rem">{{ $a->phone }}</div></td>
                <td>{{ $a->vehicleLabel() }}<div class="muted" style="font-size:.8rem">{{ $a->serviceLabel() }}</div></td>
                <td>{{ $a->slotLabel() ?? '—' }}</td>
                <td><span class="status status-{{ $a->status === 'confirmed' ? 'assigned' : $a->status }}">{{ $a->statusLabel() }}</span></td>
                <td class="muted">{{ $a->created_at->format('d/m/Y H:i') }}</td>
                <td class="actions"><a href="{{ route('admin.appointments.show', $a) }}" class="btn btn-light btn-sm">{{ __('admin.orders.open') }}</a></td>
            </tr>
        @empty
            <x-empty-row cols="6" icon="calendar-check" :title="__('admin.empty.appointments')" :text="__('admin.empty.appointments_text')" />
        @endforelse
        </tbody>
    </table>
</div>
{{ $appointments->links() }}
@endsection
