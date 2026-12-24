<div>
    <div class="row">
        <div class="col-lg-10 col-md-12 col-sm-12 col-xs-12">
            <h4> FARMACIA - <b> STOCK DE MEDICAMENTOS </b></h5>
        </div>
        <!--
        <div class="col-lg-2 col-md-12 col-sm-12 col-xs-12 text-end">
            <?php if (isset($component)) { $__componentOriginal8be5f430792e886e5793ea4976d1d50c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal8be5f430792e886e5793ea4976d1d50c = $attributes; } ?>
<?php $component = App\View\Components\AgregarButton::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('agregar-button'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(App\View\Components\AgregarButton::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['wire:click' => 'redirigirRegistrarSolicitudAlmancen']); ?>REGISTRAR <?php echo $__env->renderComponent(); ?>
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
        -->
    </div>
    <br>
    <div class="row">
        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
            <?php
$__split = function ($name, $params = []) {
    return [$name, $params];
};
[$__name, $__params] = $__split('farmacia.farmacia.stock.stock-farmacia-table');

$__html = app('livewire')->mount($__name, $__params, 'lw-4066288791-0', $__slots ?? [], get_defined_vars());

echo $__html;

unset($__html);
unset($__name);
unset($__params);
unset($__split);
if (isset($__slots)) unset($__slots);
?>
            
        </div>
    </div>
    <?php echo $__env->make('livewire.farmacia.farmacia.stock.modalVerStockMedFarmacia', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    <?php echo $__env->make('livewire.farmacia.farmacia.stock.modalBinCardFarmacia', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
</div>
<?php /**PATH C:\Users\TIC-HP\Sighov2_etapa2_nuevo\resources\views/livewire/farmacia/farmacia/stock/stock-farmacia-main.blade.php ENDPATH**/ ?>