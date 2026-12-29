@extends('layouts.site')
@section('title', __('garage.gallery.seo_title'))
@section('title_suffix', '3K Auto Services')
@section('description', __('garage.gallery.seo_description'))
@section('og_image', config('seo.og_image_garage'))
@section('geo', $settings['garage_lat'].';'.$settings['garage_lng'])

@section('content')
@include('partials.page-hero', ['image' => 'photos/f150-pont-elevateur.webp', 'position' => '50% 55%', 'titleHtml' => __('garage.gallery.title_html'), 'title' => __('garage.gallery.title'), 'subtitle' => __('garage.gallery.subtitle')])
@foreach ($groups as $group => $photos)
<section @class(['g-section', 'g-alt' => $loop->even]) aria-labelledby="{{ $group }}-title">
    <div class="container">
        <div class="section-title" style="margin-bottom:30px">
            <span class="sub-title">{{ __("garage.gallery.$group.sub") }}</span>
            <h2 class="main-title" id="{{ $group }}-title">{{ __("garage.gallery.$group.title") }}</h2>
        </div>
        <div class="gallery-grid">
            @foreach ($photos as $photo)
                <figure style="margin:0">
                    <button type="button" class="gallery-item" style="width:100%" data-full="{{ asset('images/photos/'.$photo['file']) }}" data-caption="{{ $photo['caption'] }}" aria-label="{{ __('garage.gallery.enlarge', ['caption' => $photo['caption']]) }}">
                        <img src="{{ asset('images/photos/thumbs/'.$photo['file']) }}" alt="{{ $photo['caption'] }}" loading="lazy" width="800" height="600">
                    </button>
                    <figcaption style="padding:10px 2px 0;font-size:14px;line-height:1.45">
                        <b style="display:block">{{ $photo['caption'] }}</b>
                        @if ($photo['service'])
                            <a href="{{ route('garage.service', $photo['service']) }}" style="color:var(--red);font-size:13px;font-weight:600">{{ $garageServices[$photo['service']]['title'] }} →</a>
                        @endif
                    </figcaption>
                </figure>
            @endforeach
        </div>
    </div>
</section>
@endforeach

<div class="lightbox" id="lightbox" hidden>
    <button type="button" class="lightbox-close" aria-label="{{ __('common.nav.close') }}">&times;</button>
    <figure><img src="" alt=""><figcaption></figcaption></figure>
</div>
@endsection

@push('scripts')
    <script src="{{ asset('js/lightbox.js') }}?v=1"></script>
@endpush
