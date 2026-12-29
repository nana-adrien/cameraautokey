{{-- Ligne de tableau vide. Avec un filtre actif, le message propose de le retirer. --}}
@props(['cols', 'icon' => 'inbox', 'title', 'text' => null, 'filters' => ['q', 'status', 'from', 'to', 'type', 'offre']])
@php $isFiltered = collect($filters)->contains(fn (string $filter): bool => request()->filled($filter)); @endphp
<tr class="empty-row"><td colspan="{{ $cols }}">
    @if ($isFiltered)
        <x-empty icon="search" :title="__('admin.empty.filtered')" :text="__('admin.empty.filtered_text')">
            <a href="{{ url()->current() }}" class="btn btn-light btn-sm">{{ __('admin.empty.show_all') }}</a>
        </x-empty>
    @else
        <x-empty :icon="$icon" :title="$title" :text="$text">{{ $slot }}</x-empty>
    @endif
</td></tr>
