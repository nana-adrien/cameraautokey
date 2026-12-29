@extends('layouts.site')
@section('title', __('garage.appointment.seo_title'))
@section('title_suffix', '3K Auto Services')
@section('description', __('garage.appointment.seo_description'))
@section('og_image', config('seo.og_image_garage'))
@section('geo', $settings['garage_lat'].';'.$settings['garage_lng'])

@section('content')
@include('partials.page-hero', ['image' => 'photos/f150-pont-elevateur.webp', 'position' => '50% 40%', 'titleHtml' => __('garage.appointment.title_html'), 'title' => __('garage.appointment.title'), 'subtitle' => __('garage.appointment.subtitle'), 'cta' => false])
<div class="content-wrap grid">
    <div>
        <x-sc icon="far fa-calendar-check" title="{{ __('garage.appointment.form_title') }}" sub="{{ __('garage.appointment.form_sub') }}">
            @if (session('appointment_sent'))
                <div class="flash-success" role="status">✓ {{ __('garage.appointment.sent') }}</div>
            @endif
            <form method="POST" action="{{ route('garage.appointment.store') }}" data-track-form="rendez-vous" data-steps="{{ json_encode(__('common.steps')) }}">
                @csrf
                <fieldset data-step="{{ __('garage.appointment.contact') }}">
                <h3 class="steps-legend" style="margin:0 0 12px">{{ __('garage.appointment.contact') }}</h3>
                <div class="inp-row two">
                    <div class="inp-wrap"><label class="inp-label" for="name">{{ __('common.form.name') }} <span class="req">*</span></label><input class="dkp-input" id="name" name="name" value="{{ old('name') }}" maxlength="100" required autocomplete="name">@error('name')<span class="inp-err">{{ $message }}</span>@enderror</div>
                    <div class="inp-wrap"><label class="inp-label" for="phone">{{ __('common.form.phone') }} <span class="req">*</span></label><input class="dkp-input" id="phone" type="tel" name="phone" value="{{ old('phone') }}" maxlength="30" required autocomplete="tel">@error('phone')<span class="inp-err">{{ $message }}</span>@enderror</div>
                    <div class="inp-wrap full"><label class="inp-label" for="email">{{ __('common.form.email') }}</label><input class="dkp-input" id="email" type="email" name="email" value="{{ old('email') }}" maxlength="150" autocomplete="email">@error('email')<span class="inp-err">{{ $message }}</span>@enderror</div>
                </div>
                </fieldset>
                <fieldset data-step="{{ __('garage.appointment.vehicle') }}">
                <h3 class="steps-legend" style="margin:22px 0 12px">{{ __('garage.appointment.vehicle') }}</h3>
                <div class="inp-row two">
                    <div class="inp-wrap full"><label class="inp-label" for="brand_model">{{ __('garage.appointment.brand_model') }} <span class="req">*</span></label><input class="dkp-input" id="brand_model" name="brand_model" value="{{ old('brand_model') }}" maxlength="100" required placeholder="Toyota Hilux">@error('brand_model')<span class="inp-err">{{ $message }}</span>@enderror</div>
                    <div class="inp-wrap"><label class="inp-label" for="year">{{ __('garage.appointment.year') }}</label><input class="dkp-input" id="year" type="number" name="year" value="{{ old('year') }}" min="1950" max="{{ now()->year + 1 }}" inputmode="numeric">@error('year')<span class="inp-err">{{ $message }}</span>@enderror</div>
                    <div class="inp-wrap"><label class="inp-label" for="plate">{{ __('garage.appointment.plate') }}</label><input class="dkp-input" id="plate" name="plate" value="{{ old('plate') }}" maxlength="20">@error('plate')<span class="inp-err">{{ $message }}</span>@enderror</div>
                </div>
                </fieldset>
                <fieldset data-step="{{ __('garage.appointment.visit') }}">
                <h3 class="steps-legend" style="margin:22px 0 12px">{{ __('garage.appointment.visit') }}</h3>
                <div class="inp-row two">
                    <div class="inp-wrap full"><label class="inp-label" for="service">{{ __('garage.appointment.service') }}</label>
                        <select class="dkp-input" id="service" name="service">
                            <option value="">{{ __('garage.appointment.service_unknown') }}</option>
                            @foreach ($garageServices as $slug => $service)
                                <option value="{{ $slug }}" @selected(old('service', $selectedService) === $slug)>{{ $service['title'] }}</option>
                            @endforeach
                        </select>@error('service')<span class="inp-err">{{ $message }}</span>@enderror</div>
                    <div class="inp-wrap"><label class="inp-label" for="preferred_date">{{ __('garage.appointment.date') }}</label><input class="dkp-input" id="preferred_date" type="date" name="preferred_date" value="{{ old('preferred_date') }}" min="{{ today()->toDateString() }}">@error('preferred_date')<span class="inp-err">{{ $message }}</span>@enderror</div>
                    <div class="inp-wrap"><label class="inp-label" for="preferred_period">{{ __('garage.appointment.period') }}</label>
                        <select class="dkp-input" id="preferred_period" name="preferred_period">
                            <option value="">{{ __('garage.appointment.period_any') }}</option>
                            @foreach (\App\Models\Appointment::PERIODS as $period)
                                <option value="{{ $period }}" @selected(old('preferred_period') === $period)>{{ __("common.appointments.periods.$period") }}</option>
                            @endforeach
                        </select></div>
                    <div class="inp-wrap full"><label class="inp-label" for="message">{{ __('garage.appointment.message') }}</label><textarea class="dkp-textarea" id="message" name="message" rows="4" maxlength="2000">{{ old('message') }}</textarea>@error('message')<span class="inp-err">{{ $message }}</span>@enderror</div>
                </div>
                </fieldset>
                <button class="btn-cta">{{ __('garage.appointment.submit') }}</button>
            </form>
        </x-sc>
    </div>
    <aside>@include('partials.side-cta')</aside>
</div>
@endsection

@push('scripts')<link rel="stylesheet" href="{{ asset('css/steps.css') }}?v=1"><script src="{{ asset('js/steps.js') }}?v=1"></script>@endpush
