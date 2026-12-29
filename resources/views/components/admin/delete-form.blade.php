@props(['action', 'confirm', 'label' => __('admin.crud.delete'), 'buttonClass' => 'btn btn-danger', 'buttonStyle' => null])
{{-- Formulaire de suppression avec confirmation (gérée par public/js/admin.js). --}}
<form method="POST" action="{{ $action }}" data-confirm="{{ $confirm }}" {{ $attributes }}>
    @csrf @method('DELETE')
    <button class="{{ $buttonClass }}" @if ($buttonStyle) style="{{ $buttonStyle }}" @endif><i class="fas fa-trash-alt" aria-hidden="true"></i> {{ $label }}</button>
</form>
