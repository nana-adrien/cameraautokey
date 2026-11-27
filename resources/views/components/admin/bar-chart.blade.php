@props(['points', 'compact' => false, 'labelEvery' => 1])
{{-- Histogramme en barres : $points = [['label' => …, 'value' => …], …], un libellé tous les $labelEvery points. --}}
@php $max = max(1, $points->max('value')); @endphp
<div @class(['chart', 'compact' => $compact])>
    @foreach ($points as $point)
        <div class="col">
            <div class="bar" style="height: {{ max(2, $point['value'] / $max * 85) }}%">@if ($point['value'])<span>{{ $point['value'] }}</span>@endif</div>
            <div class="lbl">@if ($loop->index % $labelEvery === 0){{ $point['label'] }}@else&nbsp;@endif</div>
        </div>
    @endforeach
</div>
