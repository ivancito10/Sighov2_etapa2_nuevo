<div>
    <div class="input-group pr-4" style="justify-content: space-between; ">
        <h4 style="color:black;">ALMACEN DE MEDICAMENTOS - <b> LISTA DE PROVEEDORES</b></h4>
        <div class="d-flex">
            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('registrar.proveedores')): ?>
                <div class="mr-2">
                    <?php if (isset($component)) { $__componentOriginal8be5f430792e886e5793ea4976d1d50c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal8be5f430792e886e5793ea4976d1d50c = $attributes; } ?>
<?php $component = App\View\Components\AgregarButton::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('agregar-button'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(App\View\Components\AgregarButton::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['wire:click' => 'abrirModalRegistroProveedor']); ?>REGISTRAR <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal8be5f430792e886e5793ea4976d1d50c)): ?>
<?php $attributes = $__attributesOriginal8be5f430792e886e5793ea4976d1d50c; ?>
<?php unset($__attributesOriginal8be5f430792e886e5793ea4976d1d50c); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal8be5f430792e886e5793ea4976d1d50c)): ?>
<?php $component = $__componentOriginal8be5f430792e886e5793ea4976d1d50c; ?>
<?php unset($__componentOriginal8be5f430792e886e5793ea4976d1d50c); ?>
<?php endif; ?>
                    <?php echo $__env->make('livewire.farmacia.almacen-farmacia.proveedores.modalRegisterProveedor', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                </div>
            <?php endif; ?>

        </div>
    </div>
    <br>
    <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('lista.proveedores')): ?>
        <?php
$__split = function ($name, $params = []) {
    return [$name, $params];
};
[$__name, $__params] = $__split('Farmacia.AlmacenFarmacia.Proveedores.ProveedoresTable');

$__html = app('livewire')->mount($__name, $__params, 'lw-853501284-0', $__slots ?? [], get_defined_vars());

echo $__html;

unset($__html);
unset($__name);
unset($__params);
unset($__split);
if (isset($__slots)) unset($__slots);
?>
    <?php endif; ?>
    <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('ver.proveedores')): ?>
        <!-- Modal para Ver datos del proveedor -->
        <?php echo $__env->make('livewire.farmacia.almacen-farmacia.proveedores.modalVerProveedor', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    <?php endif; ?>
    <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('editar.proveedores')): ?>
        <!-- Modal para Editar datos del proveedor -->
        <?php echo $__env->make('livewire.farmacia.almacen-farmacia.proveedores.modalEditarProveedor', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    <?php endif; ?>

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

<script>
    document.addEventListener('HabilitarEstadoProveedor', function() {
        Swal.fire({
            title: '¿Habilitar Proveedor?',
            text: "Se habilitará el proveedor seleccionado",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Sí, habilitar',
            cancelButtonText: 'No, cancelar'
        }).then((result) => {
            if (result.isConfirmed) {
                Livewire.dispatch('cambiarEstado');
            } else {
                Swal.fire({
                    title: "¡Cancelado!",
                    text: "Se canceló la operación",
                    icon: "error"
                });
            }
        });
    });

    document.addEventListener('InhabilitarEstadoProveedor', function() {
        console.log('cambiarEstadoProveedor');
        Swal.fire({
            title: '¿Deshabilitar Proveedor?',
            text: "Se deshabilitará el proveedor seleccionado",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Sí, deshabilitar',
            cancelButtonText: 'No, cancelar'
        }).then((result) => {
            if (result.isConfirmed) {

                Livewire.dispatch('cambiarEstado');

            } else {
                Swal.fire({
                    title: "¡Cancelado!",
                    text: "Se canceló la validación",
                    icon: "error"
                });
            }
        });
    });
    document.addEventListener('proveedorHabilitado', function() {
        Swal.fire({
            title: 'Habilitado!',
            text: "Se habilitó el proveedor con éxito.",
            icon: 'success'
        });
    });


    document.addEventListener('proveedorDeshabilitado', function() {
        Swal.fire({
            title: 'Deshabilitado!',
            text: "Se deshabilitó el proveedor con éxito.",
            icon: 'success'
        });
    });
</script>
<?php /**PATH C:\Users\TIC-HP\Sighov2_etapa2_nuevo\resources\views/livewire/farmacia/almacen-farmacia/proveedores/proveedores-main.blade.php ENDPATH**/ ?>