@props(['action', 'confirm', 'label' => __('admin.crud.delete'), 'buttonClass' => 'btn btn-danger', 'buttonStyle' => null])
{{-- Formulaire de suppression avec confirmation : le texte traduit est injecté côté serveur. --}}
<form method="POST" action="{{ $action }}" onsubmit="return confirm(@js($confirm))" {{ $attributes }}>
    @csrf @method('DELETE')
    <button class="{{ $buttonClass }}" @if ($buttonStyle) style="{{ $buttonStyle }}" @endif>{{ $label }}</button>
</form>
