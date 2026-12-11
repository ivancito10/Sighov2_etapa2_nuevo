<?php $__env->startSection('contenido'); ?>
<!-- Contenido específico de la vista Index -->

<?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('super-admin-only')): ?>
<?php
$__split = function ($name, $params = []) {
    return [$name, $params];
};
[$__name, $__params] = $__split('administracion.roles-permisos.roles-permisos-main');

$__html = app('livewire')->mount($__name, $__params, 'lw-3223862771-0', $__slots ?? [], get_defined_vars());

echo $__html;

unset($__html);
unset($__name);
unset($__params);
unset($__split);
if (isset($__slots)) unset($__slots);
?>
<?php else: ?>

<p style="color: red;font-size: 25px;"><em><b>No tienes permisos para
            acceder a
            esta sección.</b></em></p>
<?php endif; ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('principal', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\TIC-HP\Sighov2_etapa2_nuevo\resources\views/Administracion/RolesPermisos/index.blade.php ENDPATH**/ ?>