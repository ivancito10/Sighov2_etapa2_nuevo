<div>

    <div class=" row d-flex justify-content-between align-items-center pr-4">
        <h4> FARMACIA - <b> LISTA DE CIERRE DE GESTIÓN</b></h4>
        <div class="d-flex">
            <div class="mr-2">
                <?php if (isset($component)) { $__componentOriginal2859fc321658f35c8e0c77aa767abe6a = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal2859fc321658f35c8e0c77aa767abe6a = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.pdf2-button','data' => ['wire:click' => 'reporteCierreFarmacia','style' => 'padding:6px']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('pdf2-button'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['wire:click' => 'reporteCierreFarmacia','style' => 'padding:6px']); ?>
                    <b>REPORTES</b>
                 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal2859fc321658f35c8e0c77aa767abe6a)): ?>
<?php $attributes = $__attributesOriginal2859fc321658f35c8e0c77aa767abe6a; ?>
<?php unset($__attributesOriginal2859fc321658f35c8e0c77aa767abe6a); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal2859fc321658f35c8e0c77aa767abe6a)): ?>
<?php $component = $__componentOriginal2859fc321658f35c8e0c77aa767abe6a; ?>
<?php unset($__componentOriginal2859fc321658f35c8e0c77aa767abe6a); ?>
<?php endif; ?>
            </div>
            <div class="mr-2">
                <?php if (isset($component)) { $__componentOriginal86f5d97602a9efec18dfa5f1aa788042 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal86f5d97602a9efec18dfa5f1aa788042 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.ver-excel-button','data' => ['wire:click' => 'reporteExcelCierreFarmacia','style' => 'padding:6px']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('ver-excel-button'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['wire:click' => 'reporteExcelCierreFarmacia','style' => 'padding:6px']); ?>
                    <b>REPORTES</b>
                 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal86f5d97602a9efec18dfa5f1aa788042)): ?>
<?php $attributes = $__attributesOriginal86f5d97602a9efec18dfa5f1aa788042; ?>
<?php unset($__attributesOriginal86f5d97602a9efec18dfa5f1aa788042); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal86f5d97602a9efec18dfa5f1aa788042)): ?>
<?php $component = $__componentOriginal86f5d97602a9efec18dfa5f1aa788042; ?>
<?php unset($__componentOriginal86f5d97602a9efec18dfa5f1aa788042); ?>
<?php endif; ?>
            </div>
            <?php
$__split = function ($name, $params = []) {
    return [$name, $params];
};
[$__name, $__params] = $__split('Farmacia.Farmacia.Cierre-gestion.Cierre-gestion-register');

$__html = app('livewire')->mount($__name, $__params, 'lw-2832169413-0', $__slots ?? [], get_defined_vars());

echo $__html;

unset($__html);
unset($__name);
unset($__params);
unset($__split);
if (isset($__slots)) unset($__slots);
?>
        </div>
    </div>


    <br>
    <div class="row">
        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
            <?php
$__split = function ($name, $params = []) {
    return [$name, $params];
};
[$__name, $__params] = $__split('farmacia.farmacia.cierre-gestion.cierre-gestion-farmacia-table');

$__html = app('livewire')->mount($__name, $__params, 'lw-2832169413-1', $__slots ?? [], get_defined_vars());

echo $__html;

unset($__html);
unset($__name);
unset($__params);
unset($__split);
if (isset($__slots)) unset($__slots);
?>
        </div>
    </div>
    <?php echo $__env->make('livewire.farmacia.farmacia.cierre-gestion.modalVerCierreFarmacia', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    <?php echo $__env->make('livewire.farmacia.farmacia.cierre-gestion.modalEditarCierreFarmacia', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    <?php echo $__env->make('livewire.farmacia.farmacia.cierre-gestion.modalAgregarPrecioFarmacia', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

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
<?php /**PATH C:\Users\TIC-HP\Sighov2_etapa2_nuevo\resources\views/livewire/farmacia/farmacia/cierre-gestion/cierre-gestion-main.blade.php ENDPATH**/ ?>