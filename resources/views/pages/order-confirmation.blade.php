@extends('layouts.site')
@section('title', __('pages.confirmation.title'))
@section('noindex', '1')

@section('content')
<nav class="step-bar" aria-label="{{ __('pages.confirmation.steps_aria') }}">
    <div class="step-tab done"><span class="sn">✓</span><span class="sl">{{ __('pages.confirmation.step_config') }}</span></div>
    <div class="step-tab done"><span class="sn">✓</span><span class="sl">{{ __('pages.confirmation.step_location') }}</span></div>
    <div class="step-tab done"><span class="sn">✓</span><span class="sl">{{ __('pages.confirmation.step_validation') }}</span></div>
    <div class="step-tab active"><span class="sn">4</span><span class="sl">{{ __('pages.confirmation.step_confirmation') }}</span></div>
</nav>
<div class="content-wrap" style="max-width:760px">
    <x-sc icon="fas fa-check" title="{{ __('pages.confirmation.title') }}" sub="{{ __('pages.confirmation.subtitle') }}">
        <div style="text-align:center;padding:10px 0">
            <div class="success-icon"><i class="fas fa-check"></i></div>
            <h2 style="font-family:var(--fb);font-size:24px;font-weight:800;color:var(--navy)">{{ __('pages.confirmation.thanks', ['name' => \Illuminate\Support\Str::before($order->customer_name, ' ')]) }}</h2>
            <p style="color:var(--muted);max-width:480px;margin:8px auto 0">{{ __('pages.confirmation.intro') }}</p>
            <div class="success-receipt">
                <div class="receipt-row"><span class="receipt-lbl">{{ __('pages.track.reference') }}</span><span class="receipt-val">{{ $order->reference }}</span></div>
                <div class="receipt-row"><span class="receipt-lbl">{{ __('pages.track.status') }}</span><span class="badge-status status-{{ $order->status }}">{{ $order->statusLabel() }}</span></div>
                <div class="receipt-row"><span class="receipt-lbl">{{ __('pages.track.vehicle') }}</span><span class="receipt-val">{{ $order->brand_model }} ({{ $order->year }}) — {{ $order->plate }}</span></div>
                <div class="receipt-row"><span class="receipt-lbl">{{ __('pages.track.need') }}</span><span class="receipt-val">{{ $order->label('need') }}</span></div>
                <div class="receipt-row"><span class="receipt-lbl">{{ __('pages.confirmation.key') }}</span><span class="receipt-val">{{ $order->label('key_type') }} × {{ $order->quantity }}</span></div>
                <div class="receipt-row"><span class="receipt-lbl">{{ __('pages.confirmation.address') }}</span><span class="receipt-val">{{ $order->address }}, {{ $order->district }}, {{ $order->city }}</span></div>
                <div class="receipt-row"><span class="receipt-lbl">{{ __('pages.confirmation.emergency') }}</span><span class="receipt-val">{{ $order->emergency ? __('pages.confirmation.yes') : __('pages.confirmation.no') }}</span></div>
            </div>
            <p style="font-size:13px;color:var(--muted)">{!! __('pages.confirmation.keep_reference', ['url' => route('orders.track')]) !!}</p>
            <div style="display:flex;gap:10px;justify-content:center;flex-wrap:wrap;margin-top:16px">
                <a href="{{ URL::signedRoute('orders.pdf', $order) }}" class="btn-red">{{ __('pages.confirmation.download') }}</a>
                <a href="{{ route('home') }}" class="btn-red" style="background:var(--navy)">{{ __('pages.confirmation.back_home') }}</a>
            </div>
        </div>
    </x-sc>
</div>
@endsection
