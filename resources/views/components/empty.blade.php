{{-- Message affiché à la place d'un tableau, d'une liste ou d'un graphique sans donnée. --}}
@props(['icon' => 'inbox', 'title', 'text' => null])
<div {{ $attributes->class('empty') }}>
    <span class="empty-ic"><i class="fas fa-{{ $icon }}" aria-hidden="true"></i></span>
    <b>{{ $title }}</b>
    @if ($text)<p>{{ $text }}</p>@endif
    @if ($slot->isNotEmpty())<div class="empty-actions">{{ $slot }}</div>@endif
</div>
