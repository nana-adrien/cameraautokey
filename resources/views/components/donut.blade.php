{{-- Répartition d'un total : diagramme circulaire ou barres au choix. La légende donne toujours les chiffres. --}}
@props(['id', 'title', 'items', 'caption', 'emptyTitle', 'emptyText' => null])
@php
    $total = array_sum(array_column($items, 'value'));
    $start = 0;
    $isSplit = count(array_filter($items, fn (array $item): bool => $item['value'] > 0)) > 1;
@endphp
<section {{ $attributes->class('card viz') }}>
    <div class="card-title">
        <span>{{ $title }}</span>
        @if ($total > 0)
            <span class="viz-switch" role="group" aria-label="{{ __('admin.analytics.chart_type') }}">
                <button type="button" data-viz-type="donut" aria-pressed="true" title="{{ __('admin.analytics.donut') }}" aria-label="{{ __('admin.analytics.donut') }}"><i class="fas fa-chart-pie" aria-hidden="true"></i></button>
                <button type="button" data-viz-type="bar" aria-pressed="false" title="{{ __('admin.analytics.bars') }}" aria-label="{{ __('admin.analytics.bars') }}"><i class="fas fa-align-left" aria-hidden="true"></i></button>
            </span>
        @endif
    </div>
    @if ($total > 0)
        <div class="donut" data-donut="{{ $id }}">
            <div class="donut-ring">
                <svg viewBox="0 0 160 160" aria-hidden="true">
                    @foreach ($items as $item)
                        @continue ($item['value'] === 0)
                        {{-- Rayon 66 : périmètre 414,7, avec 2 px d'espace entre deux parts. --}}
                        @php $length = $item['value'] / $total * 414.7; @endphp
                        <circle cx="80" cy="80" r="66" fill="none" stroke-width="20" style="stroke: {{ $item['color'] }}" stroke-dasharray="{{ round($isSplit ? max(1, $length - 2) : 414.7, 2) }} 415" stroke-dashoffset="{{ round(-$start, 2) }}" data-tip="{{ $item['label'] }}" data-tip-value="{{ number_format($item['value'], 0, ',', ' ') }} · {{ round($item['value'] / $total * 100) }} %"></circle>
                        @php $start += $length; @endphp
                    @endforeach
                </svg>
                <div class="donut-total"><b>{{ number_format($total, 0, ',', ' ') }}</b><span>{{ $caption }}</span></div>
            </div>
            <ul class="legend">
                @foreach ($items as $item)
                    @php $share = $item['value'] / $total * 100; @endphp
                    <li>
                        <i style="background: {{ $item['color'] }}"></i>
                        @isset($item['url'])<a href="{{ $item['url'] }}">{{ $item['label'] }}</a>@else<span>{{ $item['label'] }}</span>@endisset
                        <b>{{ number_format($item['value'], 0, ',', ' ') }}</b><small>{{ round($share) }} %</small>
                        <div class="track"><div style="width: {{ round($share, 1) }}%; background: {{ $item['color'] }}"></div></div>
                    </li>
                @endforeach
            </ul>
        </div>
    @else
        <x-empty icon="chart-pie" :title="$emptyTitle" :text="$emptyText" />
    @endif
</section>
