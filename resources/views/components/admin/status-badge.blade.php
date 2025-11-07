@props([
    'status',
    'type' => 'auto'
])

@php
    if ($type === 'auto') {
        $badgeClass = match(strtolower($status)) {
            'activo', 'activa', 'entregada', 'completada', 'pagado' => 'status-success',
            'inactivo', 'inactiva', 'cancelada', 'rechazada' => 'status-error',
            'borrador', 'pendiente', 'en proceso', 'procesando' => 'status-process',
            default => 'status-secondary'
        };
    } else {
        $badgeClass = 'status-' . $type;
    }
@endphp

<span class="status-badge {{ $badgeClass }}">
    {{ $status }}
</span>
