{{-- Évolution dans le temps, en barres ou en courbe au choix (tracé par public/js/charts.js). --}}
@props(['id', 'title', 'points', 'color' => 'var(--viz-1)', 'unit' => '', 'total' => null, 'emptyTitle', 'emptyText' => null])
<section {{ $attributes->class('card viz') }}>
    <div class="card-title">
        <span>{{ $title }}@if ($total !== null)<small>{{ $total }}</small>@endif</span>
        @if ($points->sum('value') > 0)
            <span class="viz-switch" role="group" aria-label="{{ __('admin.analytics.chart_type') }}">
                <button type="button" data-viz-type="line" aria-pressed="true"><i class="fas fa-chart-line" aria-hidden="true"></i> {{ __('admin.analytics.line') }}</button>
                <button type="button" data-viz-type="bar" aria-pressed="false"><i class="fas fa-chart-bar" aria-hidden="true"></i> {{ __('admin.analytics.bars') }}</button>
            </span>
        @endif
    </div>
    @if ($points->sum('value') > 0)
        <div class="viz-plot" data-chart="{{ $id }}" data-points="{{ $points->values()->toJson() }}" data-unit="{{ $unit }}" style="--viz: {{ $color }}" tabindex="0" role="img" aria-label="{{ $title }}"></div>
        <details class="viz-table">
            <summary>{{ __('admin.analytics.show_table') }}</summary>
            <div><table><tbody>
                @foreach ($points as $point)<tr><td>{{ $point['full'] }}</td><td class="num">{{ number_format($point['value'], 0, ',', ' ') }} {{ $unit }}</td></tr>@endforeach
            </tbody></table></div>
        </details>
    @else
        <x-empty icon="chart-bar" :title="$emptyTitle" :text="$emptyText" />
    @endif
</section>
