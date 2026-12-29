{{-- Panneau latéral de modification, ouvert par un bouton [data-drawer-open="id"] ; logique dans public/js/admin.js. --}}
@props(['id', 'title' => ''])
<dialog class="drawer" id="{{ $id }}" aria-labelledby="{{ $id }}-title" data-discard="{{ __('admin.crud.discard') }}">
    <div class="drawer-head">
        <h2 id="{{ $id }}-title">{{ $title }}</h2>
        <button type="button" class="drawer-close" data-drawer-close aria-label="{{ __('admin.crud.close') }}"><i class="fas fa-times" aria-hidden="true"></i></button>
    </div>
    <div class="drawer-body">{{ $slot }}</div>
</dialog>
