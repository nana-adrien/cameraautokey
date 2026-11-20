@extends('layouts.site')
@section('title', __('pages.track.title'))
@section('noindex', '1')

@section('content')
@include('partials.page-hero', ['image' => 'photos/cles-toyota-tacoma.webp', 'titleHtml' => __('pages.track.hero_title'), 'title' => __('pages.track.title'), 'subtitle' => __('pages.track.subtitle'), 'cta' => false, 'trust' => false])
<div class="content-wrap" style="max-width:760px">
    <x-sc icon="fas fa-search" title="{{ __('pages.track.form_title') }}">
        <form method="POST" action="{{ route('orders.track.search') }}" data-track-form="track">
            @csrf
            <div class="inp-row two">
                <div class="inp-wrap"><label class="inp-label" for="reference">{{ __('pages.track.reference') }} <span class="req">*</span></label><input class="dkp-input" id="reference" name="reference" value="{{ old('reference', request('reference')) }}" placeholder="CAK-261109-XXXXX" required>@error('reference')<span class="inp-err">{{ $message }}</span>@enderror</div>
                <div class="inp-wrap"><label class="inp-label" for="customer_email">{{ __('pages.contact.email') }} <span class="req">*</span></label><input class="dkp-input" id="customer_email" type="email" name="customer_email" value="{{ old('customer_email', request('customer_email')) }}" required>@error('customer_email')<span class="inp-err">{{ $message }}</span>@enderror</div>
            </div>
            <button class="btn-cta">{{ __('pages.track.search') }}</button>
        </form>
        @if (! empty($notFound))
            <div class="flash-error" style="margin-top:16px">{{ __('pages.track.not_found') }}</div>
        @endif
    </x-sc>

    @isset($order)
        @php $steps = ['pending', 'assigned', 'in_progress', 'completed']; $idx = array_search($order->status, $steps); @endphp
        <x-sc icon="fas fa-clipboard-list" title="{{ __('pages.track.order', ['reference' => $order->reference]) }}">
            @if ($order->status !== 'cancelled')
                <div class="step-bar" style="padding:0;margin-bottom:16px;flex-wrap:wrap">
                    @foreach ($steps as $i => $s)
                        <div @class(['step-tab', 'done' => $idx !== false && $i < $idx, 'active' => $i === $idx, 'step-future' => $idx !== false && $i > $idx])><span class="sn">{{ $i + 1 }}</span><span class="sl">{{ __('common.orders.statuses.'.$s) }}</span></div>
                    @endforeach
                </div>
            @endif
            <div class="success-receipt" style="margin:0;max-width:none">
                <div class="receipt-row"><span class="receipt-lbl">{{ __('pages.track.status') }}</span><span class="badge-status status-{{ $order->status }}">{{ $order->statusLabel() }}</span></div>
                <div class="receipt-row"><span class="receipt-lbl">{{ __('pages.track.vehicle') }}</span><span class="receipt-val">{{ $order->brand_model }} — {{ $order->plate }}</span></div>
                <div class="receipt-row"><span class="receipt-lbl">{{ __('pages.track.need') }}</span><span class="receipt-val">{{ $order->label('need') }}</span></div>
                <div class="receipt-row"><span class="receipt-lbl">{{ __('pages.track.technician') }}</span><span class="receipt-val">{{ $order->technician?->name ?? __('pages.track.assigned_pending') }}</span></div>
                <div class="receipt-row"><span class="receipt-lbl">{{ __('pages.track.created') }}</span><span class="receipt-val">{{ $order->created_at->translatedFormat(__('pages.track.date_format')) }}</span></div>
            </div>
        </x-sc>
    @endisset
</div>
@endsection
