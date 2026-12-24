<div>
    <div class="row">
        <div class="col-lg-10 col-md-12 col-sm-12 col-xs-12">
            <h4> ALMACEN DE MEDICAMENTOS - <b> LISTADO DE INGRESO DE MEDICAMENTOS</b></h5>
        </div>
        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('registrar.ingresos')): ?>
            <div class="col-lg-2 col-md-12 col-sm-12 col-xs-12 d-flex justify-content-end">
                <?php if (isset($component)) { $__componentOriginal8be5f430792e886e5793ea4976d1d50c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal8be5f430792e886e5793ea4976d1d50c = $attributes; } ?>
<?php $component = App\View\Components\AgregarButton::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('agregar-button'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(App\View\Components\AgregarButton::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['wire:click' => 'registrar_ingreso']); ?>REGISTRAR <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal8be5f430792e886e5793ea4976d1d50c)): ?>
<?php $attributes = $__attributesOriginal8be5f430792e886e5793ea4976d1d50c; ?>
<?php unset($__attributesOriginal8be5f430792e886e5793ea4976d1d50c); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal8be5f430792e886e5793ea4976d1d50c)): ?>
<?php $component = $__componentOriginal8be5f430792e886e5793ea4976d1d50c; ?>
<?php unset($__componentOriginal8be5f430792e886e5793ea4976d1d50c); ?>
<?php endif; ?>
            </div>
        <?php endif; ?>
    </div>
    <br>
    <div class="row">
        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('lista.ingresos')): ?>
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <?php
$__split = function ($name, $params = []) {
    return [$name, $params];
};
[$__name, $__params] = $__split('farmacia.almacen-farmacia.ingreso-medicamentos.ingreso-medicamentos-table');

$__html = app('livewire')->mount($__name, $__params, 'lw-2291983359-0', $__slots ?? [], get_defined_vars());

echo $__html;

unset($__html);
unset($__name);
unset($__params);
unset($__split);
if (isset($__slots)) unset($__slots);
?>
            </div>
        <?php endif; ?>
    </div>
    <!-- Modal para Ver datos de ingreso de medicamentos -->
    <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('ver.ingresos')): ?>
        <?php echo $__env->make('livewire.farmacia.almacen-farmacia.ingreso-medicamentos.modalVerIngresoMedicamentos', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
        <?php echo $__env->make('livewire.farmacia.almacen-farmacia.ingreso-medicamentos.modalEditarFechaVencimiento', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    <?php endif; ?>
    <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('registrar.ingresos')): ?>
        <?php echo $__env->make('livewire.farmacia.almacen-farmacia.ingreso-medicamentos.modalAgregarFacturas', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    <?php endif; ?>
    <div id="cargando-validar-ingreso" style="display: none;">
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
    document.addEventListener('validarIngresoAlmacen', function() {
        Swal.fire({
            title: '<b>¿Validar ingreso?</b>',
            text: "¿Está seguro de validar el ingreso? Se validarán todos los datos registrados",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Sí, validar',
            cancelButtonText: 'No, cancelar',
            allowOutsideClick: false,
            allowEscapeKey: false
        }).then((result) => {
            if (result.isConfirmed) {
                Livewire.dispatch('registrarIngresoMedicamentos');
                document.getElementById('cargando-validar-ingreso').style.display = 'block';
            }
        });
    });

    document.addEventListener('noExisteIngresoError', function() {
        Swal.fire({
            title: '<b>Ingreso no encontrado</b>',
            text: 'Verifique e intente nuevamente',
            icon: 'error',
            allowOutsideClick: false,
            allowEscapeKey: false
        });
    });

    document.addEventListener('ingresoValidadoCorrectamente', function() {
        Swal.fire({
            title: '<b>Ingreso validado</b>',
            text: 'El ingreso se validó correctamente',
            icon: 'success',
            allowOutsideClick: false,
            allowEscapeKey: false
        });
    });
</script>
<?php /**PATH C:\Users\TIC-HP\Sighov2_etapa2_nuevo\resources\views/livewire/farmacia/almacen-farmacia/ingreso-medicamentos/ingreso-medicamentos-main.blade.php ENDPATH**/ ?>