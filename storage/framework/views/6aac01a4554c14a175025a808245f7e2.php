<div>
    <div class="input-group pr-4" style="justify-content: space-between; ">
        <h4 style="color:#212f3c ;">ALMACEN DE MEDICAMENTOS - <b> LISTA DE SOLICITUDES DE UNIDADES</b></h4>

    </div>
    <br>
    <div class="row">
        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('lista.almacen_farmacia_solicitudes_pendientes_unidades')): ?>
                <?php
$__split = function ($name, $params = []) {
    return [$name, $params];
};
[$__name, $__params] = $__split('farmacia.almacen-farmacia.solicitudes-unidades.solicitudes-unidades-table');

$__html = app('livewire')->mount($__name, $__params, 'lw-1810284063-0', $__slots ?? [], get_defined_vars());

echo $__html;

unset($__html);
unset($__name);
unset($__params);
unset($__split);
if (isset($__slots)) unset($__slots);
?>
            <?php endif; ?>
            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('ver.almacen_farmacia_solicitudes_pendientes_unidades')): ?>
                <?php echo $__env->make('livewire.farmacia.almacen-farmacia.solicitudes-unidades.modalVerSolicitud', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
            <?php endif; ?>
            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('pdf.almacen_farmacia_solicitudes_pendientes_unidades')): ?>
                <?php echo $__env->make('livewire.farmacia.almacen-farmacia.solicitudes-unidades.modalVerPdfSolicitud', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
            <?php endif; ?>
        </div>
        <div wire:loading>
            <?php if (isset($component)) { $__componentOriginal4ecd79f71a8361a29327da669d3faedc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal4ecd79f71a8361a29327da669d3faedc = $attributes; } ?>
<?php $component = App\View\Components\CargandoDos::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('cargando-dos'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(App\View\Components\CargandoDos::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal4ecd79f71a8361a29327da669d3faedc)): ?>
<?php $attributes = $__attributesOriginal4ecd79f71a8361a29327da669d3faedc; ?>
<?php unset($__attributesOriginal4ecd79f71a8361a29327da669d3faedc); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal4ecd79f71a8361a29327da669d3faedc)): ?>
<?php $component = $__componentOriginal4ecd79f71a8361a29327da669d3faedc; ?>
<?php unset($__componentOriginal4ecd79f71a8361a29327da669d3faedc); ?>
<?php endif; ?>
        </div>

    </div>
</div>

<script>
    window.addEventListener('anular_solicitud', event => {
        Swal.fire({
            title: `Anular solicitud?`,
            icon: 'question',
            text: 'Describa el motivo a continuación:',
            input: "text",
            //inputLabel: "OBSERVACIÓN: ",
            inputAttributes: {
                autocapitalize: "on"
            },
            showCancelButton: true,
            confirmButtonText: "Si, anular",
            cancelButtonText: "No, cancelar",
            showLoaderOnConfirm: true,
            preConfirm: async (motivo_texto) => {
                if (!motivo_texto) {
                    Swal.showValidationMessage(`Introduzca el motivo de la anulación porfavor`);
                    return false;
                }
                return motivo_texto;
            },
            allowOutsideClick: () => !Swal.isLoading()


        }).then((result) => {
            if (result.isConfirmed) {
                Livewire.dispatch('guardar_anular_solicitud', [result.value]);
            }
            /*else {
                           Swal.fire({
                               title: "Anulacion cancelada",
                               text: "No se anuló la solicitud.",
                               icon: "warning"
                           });
                       }*/
        });
    });

    document.addEventListener('solicitudAnulada', function() {
        Swal.fire({
            title: 'Solicitud anulada',
            text: "Se anuló la solicitud correctamente",
            icon: 'success'

        });
    });

    document.addEventListener('errorAnulacion', function() {
        Swal.fire({
            title: "Cancelado!",
            text: "No se anuló la solicitud.",
            icon: "error"

        });
    });
</script>
<?php /**PATH C:\Users\TIC-HP\Sighov2_etapa2_nuevo\resources\views/livewire/farmacia/almacen-farmacia/solicitudes-unidades/solicitudes-unidades-main.blade.php ENDPATH**/ ?>