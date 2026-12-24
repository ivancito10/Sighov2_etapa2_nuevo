@extends('principal')

@section('contenido')

@can('menu.registrar_inyeccion')
    @livewire('enfermeria.inyectables.inyectables-main')
@else
     <acceso-denegado></acceso-denegado>
@endcan

<script>
    document.addEventListener('DOMContentLoaded', function() {
        @if(session('evento'))
            let evento = "{{ session('evento') }}";
            if (evento === 'InyeccionRegistrada') {
                Swal.fire({
                    title: "¡Guardado!",
                    text: "La atención de enfermería se registró exitosamente.",
                    icon: "success"
                });
            } else if (evento === 'InyeccionActualizada') {
                Swal.fire({
                    title: "¡Actualizado!",
                    text: "La atención de enfermería se actualizó exitosamente.",
                    icon: "success"
                });
            } else if (evento === 'InyeccionCancelada') {
                Swal.fire({
                    title: "Cancelado",
                    text: "Se canceló el registro.",
                    icon: "error"
                });
            }
        @endif
    });
</script>
@stop