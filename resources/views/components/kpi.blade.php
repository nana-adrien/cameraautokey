{{-- Chiffre clé, avec son évolution quand la période précédente est connue. --}}
@props(['icon', 'label', 'value', 'current' => null, 'previous' => null, 'against' => null, 'url' => null])
@php
    $change = $previous > 0 ? (int) round(($current - $previous) / $previous * 100) : null;
    $tag = $url ? 'a' : 'div';
@endphp
<{{ $tag }} @if ($url) href="{{ $url }}" @endif {{ $attributes->class(['card kpi', 'stat-link' => $url]) }}>
    <div class="kpi-head"><span>{{ $label }}</span><i class="fas fa-{{ $icon }}" aria-hidden="true"></i></div>
    <div class="kpi-val">{{ $value }}</div>
    <div class="kpi-foot">
        @if ($change !== null)
            <span @class(['delta', 'up' => $change > 0, 'down' => $change < 0])><i class="fas fa-{{ $change > 0 ? 'arrow-up' : ($change < 0 ? 'arrow-down' : 'equals') }}" aria-hidden="true"></i> {{ $change > 0 ? '+' : '' }}{{ $change }} %</span> {{ $against }}
        @else
            {{ $slot }}
        @endif
    </div>
</{{ $tag }}>
