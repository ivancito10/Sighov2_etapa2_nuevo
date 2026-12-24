<div>

    <div class=" row d-flex justify-content-between align-items-center pr-4">
        <h4> ALMACEN DE MEDICAMENTOS - <b> LISTA DE MEDICAMENTOS</b></h4>
        <div class="d-flex">
            <div class="mr-2">
                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('ver_cuenta_contable.almacen_farmacia_medicamentos')): ?>
                    <?php if (isset($component)) { $__componentOriginalc35ddaaa841920c80f40034bfc688c01 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalc35ddaaa841920c80f40034bfc688c01 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.archivo-button','data' => ['wire:click' => 'ver_cuenta_contable']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('archivo-button'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['wire:click' => 'ver_cuenta_contable']); ?>
                        <b>CUENTAS CONTABLES</b>
                     <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalc35ddaaa841920c80f40034bfc688c01)): ?>
<?php $attributes = $__attributesOriginalc35ddaaa841920c80f40034bfc688c01; ?>
<?php unset($__attributesOriginalc35ddaaa841920c80f40034bfc688c01); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalc35ddaaa841920c80f40034bfc688c01)): ?>
<?php $component = $__componentOriginalc35ddaaa841920c80f40034bfc688c01; ?>
<?php unset($__componentOriginalc35ddaaa841920c80f40034bfc688c01); ?>
<?php endif; ?>
                <?php endif; ?>
                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('registrar.medicamentos')): ?>
                    <?php if (isset($component)) { $__componentOriginal8be5f430792e886e5793ea4976d1d50c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal8be5f430792e886e5793ea4976d1d50c = $attributes; } ?>
<?php $component = App\View\Components\AgregarButton::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('agregar-button'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(App\View\Components\AgregarButton::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['wire:click' => 'registrarMedicamento']); ?>REGISTRAR <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal8be5f430792e886e5793ea4976d1d50c)): ?>
<?php $attributes = $__attributesOriginal8be5f430792e886e5793ea4976d1d50c; ?>
<?php unset($__attributesOriginal8be5f430792e886e5793ea4976d1d50c); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal8be5f430792e886e5793ea4976d1d50c)): ?>
<?php $component = $__componentOriginal8be5f430792e886e5793ea4976d1d50c; ?>
<?php unset($__componentOriginal8be5f430792e886e5793ea4976d1d50c); ?>
<?php endif; ?>
                <?php endif; ?>
            </div>
            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('registrar.medicamentos')): ?>
                <?php echo $__env->make('livewire.farmacia.almacen-farmacia.medicamentos.modalRegistrarMedicamento', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
            <?php endif; ?>
        </div>
    </div>


    <br>
    <div class="row">
        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('lista.medicamentos')): ?>
                <?php
$__split = function ($name, $params = []) {
    return [$name, $params];
};
[$__name, $__params] = $__split('Farmacia.Almacen-farmacia.Medicamentos.Medicamentos-table');

$__html = app('livewire')->mount($__name, $__params, 'lw-3268842605-0', $__slots ?? [], get_defined_vars());

echo $__html;

unset($__html);
unset($__name);
unset($__params);
unset($__split);
if (isset($__slots)) unset($__slots);
?>
            <?php endif; ?>
            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('ver_cuenta_contable.almacen_farmacia_medicamentos')): ?>
                <?php echo $__env->make('livewire.farmacia.almacen-farmacia.medicamentos.modalVerCuentaContable', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
            <?php endif; ?>
            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('ver.medicamentos')): ?>
                <?php echo $__env->make('livewire.farmacia.almacen-farmacia.medicamentos.modalVerMedicamento', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
            <?php endif; ?>
            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('editar.medicamentos')): ?>
                <?php echo $__env->make('livewire.farmacia.almacen-farmacia.medicamentos.modalEditarMedicamento', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
            <?php endif; ?>
            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('lista.medicamentos')): ?>
                <?php echo $__env->make('livewire.farmacia.almacen-farmacia.medicamentos.modalMaxMinMedicamento', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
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


    <script>
        document.addEventListener('habilitado', function() {
            Swal.fire({
                title: ' HABILITADO!',
                text: 'El registro fue habilitado correctamente.',
                icon: 'success'
            });
        });

        document.addEventListener('deshabilitado', function() {
            Swal.fire({
                title: ' DESHABILITADO!',
                text: 'El registro fue deshabilitado correctamente.',
                icon: 'success'
            });
        });

        window.addEventListener('deshabilitar_estado', event => {
            Swal.fire({
                title: '¿Deshabilitar estado?',
                text: "Se cambiará el estado del medicamento registrado.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Sí, deshabilitar',
                cancelButtonText: 'No, cancelar'
            }).then((result) => {
                if (result.isConfirmed) {
                    Livewire.dispatch('guardar_cambiar_estado');
                }
            });
        });


        window.addEventListener('habilitar_estado', event => {
            Swal.fire({
                title: '¿Habilitar estado?',
                text: "Se cambiará el estado del medicamento registrado.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Sí, habilitar',
                cancelButtonText: 'No, cancelar'
            }).then((result) => {
                if (result.isConfirmed) {
                    Livewire.dispatch('guardar_cambiar_estado');
                }
            });
        });

        document.addEventListener('error_servidor', function() {
            Swal.fire({
                title: ' El servidor se cayó!',
                text: 'Las cuentas contables no pueden ser visualizadas.',
                icon: 'error'
            });
        });

        document.addEventListener('medicamentoYaExiste', function() {
            Swal.fire({
                title: 'El código del medicamento ya se encuentra registrado',
                text: 'Verifique los datos e intente nuevamente',
                icon: 'warning'
            });
        });

        window.addEventListener('deshabilitar_estadoFarmacia', event => {
            Swal.fire({
                title: '¿Deshabilitar medicamento?',
                text: "Se cambiará el estado del medicamento registrado.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Sí, deshabilitar',
                cancelButtonText: 'No, cancelar'
            }).then((result) => {
                if (result.isConfirmed) {
                    Livewire.dispatch('guardar_estadoFarmacia');
                }
            });
        });

        window.addEventListener('habilitar_estadoFarmacia', event => {
            Swal.fire({
                title: '¿Habilitar medicamento?',
                text: "Se cambiará el estado del medicamento registrado.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Sí, habilitar',
                cancelButtonText: 'No, cancelar'
            }).then((result) => {
                if (result.isConfirmed) {
                    Livewire.dispatch('guardar_estadoFarmacia');
                }
            });
        });
    </script>
</div>
<?php /**PATH C:\Users\TIC-HP\Sighov2_etapa2_nuevo\resources\views/livewire/farmacia/almacen-farmacia/medicamentos/medicamentos-main.blade.php ENDPATH**/ ?>