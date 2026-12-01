@props(['action', 'confirm' => 'Tem a certeza de que pretende eliminar este registo? Esta operação não pode ser anulada.', 'label' => null, 'size' => 'sm'])
<form method="post" action="{{ $action }}" data-confirm="{{ $confirm }}" data-confirm-button="Eliminar" class="d-inline">
    @csrf
    @method('DELETE')
    <button type="submit" class="btn btn-{{ $size }} btn-outline-danger" title="Eliminar" aria-label="Eliminar">
        <i class="far fa-trash-alt"></i>@if ($label)<span class="ms-1">{{ $label }}</span>@endif
    </button>
</form>
