@extends('layouts.admin')
@section('title', __('admin.orders.title_of', ['reference' => $order->reference]))

@section('content')
<div class="page-head">
    <div>
        <a href="{{ route('admin.orders.index') }}" class="muted"><i class="fas fa-arrow-left" aria-hidden="true"></i> {{ __('admin.orders.back') }}</a>
        <h1 style="margin-top:6px">{{ $order->reference }} @if ($order->emergency)<span class="status status-pending"><i class="fas fa-bolt" aria-hidden="true"></i> {{ __('admin.orders.emergency') }}</span>@endif</h1>
    </div>
    <div class="actions">
        <a href="{{ route('admin.orders.pdf', $order) }}" class="btn btn-dark"><i class="fas fa-download" aria-hidden="true"></i> {{ __('admin.orders.download') }}</a>
        <span class="status status-{{ $order->status }}" style="font-size:.9rem">{{ $order->statusLabel() }}</span>
    </div>
</div>

<div class="grid-2">
    <div style="display:grid;gap:18px">
        <div class="card">
            <div class="card-title">{{ __('admin.orders.service') }}</div>
            <dl class="dl">
                <dt>{{ __('admin.orders.vehicle') }}</dt><dd>{{ $order->label('vehicle_type') }}</dd>
                <dt>{{ __('admin.orders.need') }}</dt><dd>{{ $order->label('need') }}</dd>
                <dt>{{ __('admin.orders.key_type') }}</dt><dd>{{ $order->label('key_type') }}</dd>
                <dt>{{ __('admin.orders.desired_key') }}</dt><dd>{{ $order->label('desired_key') }}</dd>
                <dt>{{ __('admin.orders.quantity') }}</dt><dd>{{ $order->quantity }}</dd>
                <dt>{{ __('admin.orders.warranty') }}</dt><dd>{{ $order->warranty_extension ? 'Oui' : 'Non' }}</dd>
                <dt>{{ __('admin.orders.brand_model') }}</dt><dd>{{ $order->brand_model }} ({{ $order->year }})</dd>
                <dt>{{ __('admin.orders.plate') }}</dt><dd>{{ $order->plate }}</dd>
            </dl>
        </div>
        <div class="card">
            <div class="card-title">{!! __('admin.orders.client_address') !!}</div>
            <dl class="dl">
                <dt>{{ __('admin.orders.name') }}</dt><dd>{{ $order->customer_name }}</dd>
                <dt>{{ __('admin.orders.phone') }}</dt><dd><a href="tel:{{ $order->customer_phone }}">{{ $order->customer_phone }}</a></dd>
                <dt>{{ __('admin.orders.email') }}</dt><dd><a href="mailto:{{ $order->customer_email }}">{{ $order->customer_email }}</a></dd>
                <dt>{{ __('admin.orders.address') }}</dt><dd>{{ $order->address }}, {{ $order->district }}, {{ $order->city }}</dd>
                <dt>{{ __('admin.orders.notes') }}</dt><dd>{{ $order->notes ?: '—' }}</dd>
                <dt>{{ __('admin.orders.created') }}</dt><dd>{{ $order->created_at->format(__('admin.layout.datetime_format')) }}</dd>
                @if ($order->completed_at)<dt>{{ __('admin.orders.completed') }}</dt><dd>{{ $order->completed_at->format(__('admin.layout.datetime_format')) }}</dd>@endif
            </dl>
        </div>
    </div>

    <div style="display:grid;gap:18px;align-content:start">
        <div class="card">
            <div class="card-title">{{ __('admin.orders.processing') }} <button type="button" class="btn btn-light btn-sm" data-drawer-open="edit-order"><i class="fas fa-pen" aria-hidden="true"></i> {{ __('admin.crud.edit') }}</button></div>
            <dl class="dl">
                <dt>{{ __('admin.orders.status') }}</dt><dd>{{ $order->statusLabel() }}</dd>
                <dt>{{ __('admin.orders.technician') }}</dt><dd>{{ $order->technician?->name ?? __('admin.orders.unassigned') }}</dd>
                <dt>{{ __('admin.orders.price_fcfa') }}</dt><dd>{{ \App\Support\Money::fcfa($order->estimated_price) }}</dd>
            </dl>
        </div>
        <form method="POST" action="{{ route('admin.orders.destroy', $order) }}" data-confirm="{{ __('admin.orders.delete_confirm') }}">
            @csrf @method('DELETE')
            <button class="btn btn-danger" style="width:100%;justify-content:center"><i class="fas fa-trash-alt" aria-hidden="true"></i> {{ __('admin.orders.delete') }}</button>
        </form>
    </div>
</div>

<x-drawer id="edit-order" :title="__('admin.orders.processing')">
        <form method="POST" action="{{ route('admin.orders.update', $order) }}" class="form">
            @csrf @method('PUT')
            <div class="field">
                <label for="status">{{ __('admin.orders.status') }}</label>
                <select id="status" name="status">
                    @foreach (__('common.orders.statuses') as $key => $label)
                        <option value="{{ $key }}" @selected($order->status === $key)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="field">
                <label for="technician_id">{{ __('admin.orders.technician') }}</label>
                <select id="technician_id" name="technician_id">
                    <option value="">{{ __('admin.orders.unassigned') }}</option>
                    @foreach ($technicians as $tech)
                        <option value="{{ $tech->id }}" @selected($order->technician_id === $tech->id)>{{ $tech->name }} ({{ $tech->zone }})</option>
                    @endforeach
                </select>
            </div>
            <div class="field">
                <label for="estimated_price">{{ __('admin.orders.price_fcfa') }}</label>
                <input id="estimated_price" type="number" min="0" name="estimated_price" value="{{ old('estimated_price', $order->estimated_price) }}">
                @error('estimated_price')<div class="err">{{ $message }}</div>@enderror
            </div>
            <button class="btn btn-primary" style="justify-content:center">{{ __('admin.crud.save') }}</button>
        </form>
</x-drawer>
@endsection
