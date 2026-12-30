@extends('layouts.site')
@section('title', $offer->tr('title').' — '.$offer->companyLabel())
@section('description', \Illuminate\Support\Str::limit($offer->tr('summary'), 155))
@push('jsonld')
<script type="application/ld+json">{!! \App\Support\Seo::json(\App\Support\Seo::jobPosting($offer)) !!}</script>
@endpush

@section('content')
@include('partials.page-hero', ['image' => 'photos/installation-camera-360.webp', 'titleHtml' => e($offer->tr('title')), 'title' => $offer->tr('title'), 'subtitle' => e($offer->companyLabel()).' · '.e($offer->tr('contract_type')).' · '.e($offer->tr('location')), 'cta' => false, 'trust' => false])
<div class="content-wrap grid">
    <div>
        <x-sc num="1" title="{{ __('pages.careers.the_job') }}">
            <p>{{ $offer->tr('summary') }}</p>
            <h3 class="job-h3">{{ __('pages.careers.missions') }}</h3>
            <ul class="job-list">
                @foreach (preg_split('/\R/', trim($offer->tr('description'))) as $line)
                    @if (trim($line) !== '')<li><i class="fas fa-check-circle"></i> {{ trim($line, " \t-•") }}</li>@endif
                @endforeach
            </ul>
            @if ($offer->tr('requirements'))
                <h3 class="job-h3">{{ __('pages.become.reason_4_title') }}</h3>
                <ul class="job-list">
                    @foreach (preg_split('/\R/', trim($offer->tr('requirements'))) as $line)
                        @if (trim($line) !== '')<li><i class="fas fa-user-check"></i> {{ trim($line, " \t-•") }}</li>@endif
                    @endforeach
                </ul>
            @endif
            <div class="job-meta" style="margin-top:14px">
                <span><i class="fas fa-building"></i> {{ $offer->companyLabel() }}</span>
                <span><i class="fas fa-file-signature"></i> {{ $offer->tr('contract_type') }}</span>
                <span><i class="fas fa-map-marker-alt"></i> {{ $offer->tr('location') }}</span>
                @if ($offer->closes_at)<span><i class="far fa-calendar"></i> {{ __('pages.careers.apply_until', ['date' => $offer->closes_at->format('d/m/Y')]) }}</span>@endif
            </div>
        </x-sc>

        <x-sc num="2" title="{{ __('pages.careers.apply_title') }}">
            @if (session('success'))
                <div class="flash-success">✓ {{ session('success') }}</div>
            @endif
            <form method="POST" action="{{ route('careers.apply', $offer) }}" enctype="multipart/form-data" data-track-form="recrutement" data-steps="{{ json_encode(__('common.steps')) }}">
                @csrf
                <fieldset data-step="{{ __('pages.careers.step_contact') }}">
                <div class="inp-row two">
                    <div class="inp-wrap"><label class="inp-label" for="name">{{ __('pages.careers.name') }} <span class="req">*</span></label><input class="dkp-input" id="name" name="name" value="{{ old('name') }}" required autocomplete="name">@error('name')<span class="inp-err">{{ $message }}</span>@enderror</div>
                    <div class="inp-wrap"><label class="inp-label" for="phone">{{ __('pages.contact.phone') }} <span class="req">*</span></label><input class="dkp-input" id="phone" type="tel" name="phone" value="{{ old('phone') }}" required autocomplete="tel">@error('phone')<span class="inp-err">{{ $message }}</span>@enderror</div>
                    <div class="inp-wrap full"><label class="inp-label" for="email">{{ __('pages.contact.email') }} <span class="req">*</span></label><input class="dkp-input" id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="email">@error('email')<span class="inp-err">{{ $message }}</span>@enderror</div>
                </div>
                </fieldset>
                <fieldset data-step="{{ __('pages.careers.step_file') }}">
                <div class="inp-row two">
                    <div class="inp-wrap full"><label class="inp-label" for="cv">{{ __('pages.careers.cv') }} <span class="req">*</span></label><input class="dkp-input job-file" id="cv" type="file" name="cv" accept=".pdf,.doc,.docx" required>@error('cv')<span class="inp-err">{{ $message }}</span>@enderror</div>
                    <div class="inp-wrap full"><label class="inp-label" for="message">{{ __('pages.careers.message') }}</label><textarea class="dkp-textarea" id="message" name="message" rows="4">{{ old('message') }}</textarea>@error('message')<span class="inp-err">{{ $message }}</span>@enderror</div>
                    <div class="inp-wrap full"><label class="job-consent"><input type="checkbox" name="accept_privacy" value="1" required @checked(old('accept_privacy'))> {{ __('pages.careers.consent') }}</label>@error('accept_privacy')<span class="inp-err">{{ $message }}</span>@enderror</div>
                </div>
                </fieldset>
                <button class="btn-cta"><i class="fas fa-paper-plane"></i> {{ __('pages.become.apply_title') }}</button>
            </form>
        </x-sc>
    </div>
    <aside>
        <x-sc icon="fas fa-briefcase" title="{{ __('pages.careers.other_offers') }}">
            <p><a href="{{ \App\Support\Garage::sharedRoute('careers.index') }}" style="text-decoration:underline">{{ __('pages.careers.all_offers_link') }}</a></p>
        </x-sc>
        @include('partials.side-cta', ['sideTitle' => __('pages.become.question')])
    </aside>
</div>
@endsection

@push('scripts')<link rel="stylesheet" href="{{ asset('css/steps.css') }}?v=1"><script src="{{ asset('js/steps.js') }}?v=1"></script>@endpush
