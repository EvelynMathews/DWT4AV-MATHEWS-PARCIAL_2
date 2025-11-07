@props([
    'id',
    'title',
    'message',
    'warning' => null,
    'confirmText' => 'Eliminar',
    'cancelText' => 'Cancelar',
    'confirmButtonClass' => 'btn-secondary-custom'
])

<div class="modal fade" id="{{ $id }}" tabindex="-1" aria-labelledby="{{ $id }}Label" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content card-bg">
      <div class="modal-header border-0">
        <h3 class="modal-title" id="{{ $id }}Label">{{ $title }}</h3>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
      </div>
      <div class="modal-body">
        <p>{!! $message !!}</p>
        @if($warning)
        <div class="alert alert-warning">
          <i class="bi bi-exclamation-triangle me-2"></i>
          {!! $warning !!}
        </div>
        @endif
      </div>
      <div class="modal-footer border-0">
        <button class="btn btn-light-custom" data-bs-dismiss="modal">{{ $cancelText }}</button>
        <button class="custom-btn {{ $confirmButtonClass }}" id="confirm{{ ucfirst($id) }}">{{ $confirmText }}</button>
      </div>
    </div>
  </div>
</div>
