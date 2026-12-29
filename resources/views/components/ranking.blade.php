{{-- Classement en barres horizontales, une seule couleur. --}}
@props(['title', 'items', 'emptyTitle', 'emptyText' => null, 'icon' => 'list'])
<section {{ $attributes->class('card viz') }}>
    <div class="card-title"><span>{{ $title }}</span></div>
    @if ($items->isNotEmpty())
        <div class="bar-list">
            @foreach ($items as $label => $value)
                <div class="bar-row">
                    <div class="bar-top"><span class="bar-label" title="{{ $label }}">{{ $label }}</span><b>{{ number_format($value, 0, ',', ' ') }}</b></div>
                    <div class="bar-track"><div class="bar-fill" style="width: {{ max(1, round($value / $items->max() * 100, 1)) }}%"></div></div>
                </div>
            @endforeach
        </div>
    @else
        <x-empty :icon="$icon" :title="$emptyTitle" :text="$emptyText" />
    @endif
</section>
