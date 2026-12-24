<?php $__env->startSection('contenido'); ?>
   
   <?php
$__split = function ($name, $params = []) {
    return [$name, $params];
};
[$__name, $__params] = $__split('farmacia.almacen-farmacia.solicitudes-unidades.solicitudes-unidades-main');

$__html = app('livewire')->mount($__name, $__params, 'lw-1223063309-0', $__slots ?? [], get_defined_vars());

echo $__html;

unset($__html);
unset($__name);
unset($__params);
unset($__split);
if (isset($__slots)) unset($__slots);
?>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('principal', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\TIC-HP\Sighov2_etapa2_nuevo\resources\views/Farmacia/AlmacenFarmacia/SolicitudesUnidades/index.blade.php ENDPATH**/ ?>