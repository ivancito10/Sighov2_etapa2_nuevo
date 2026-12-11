<div>
    <?php if (isset($component)) { $__componentOriginalc936e0311c797e77cf3e13bef9f32325 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalc936e0311c797e77cf3e13bef9f32325 = $attributes; } ?>
<?php $component = App\View\Components\VerModal::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('ver-modal'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(App\View\Components\VerModal::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['id' => 'verPermisoLista','labelledby' => 'verPermisoListaLabel','title' => 'AGREGAR NUEVOS PERMISOS','saveAction' => '']); ?>
        <div class='row'>
            <div class="col-lg-3 col-md-12 col-sm-12 col-xs-12">
                
                <label for="rol"  style='color:#2874A6;'> ROL </label>
                <input class="form-control" name="rol" id='rol' type= 'text' disabled wire:model='name'>
            <br>
            </div>

            <div class='col-lg-12'>
                <?php
$__split = function ($name, $params = []) {
    return [$name, $params];
};
[$__name, $__params] = $__split('administracion.roles-permisos.permisos-table');

$__html = app('livewire')->mount($__name, $__params, 'lw-3288040644-0', $__slots ?? [], get_defined_vars());

echo $__html;

unset($__html);
unset($__name);
unset($__params);
unset($__split);
if (isset($__slots)) unset($__slots);
?>
            </div>
        </div>
   
     <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalc936e0311c797e77cf3e13bef9f32325)): ?>
<?php $attributes = $__attributesOriginalc936e0311c797e77cf3e13bef9f32325; ?>
<?php unset($__attributesOriginalc936e0311c797e77cf3e13bef9f32325); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalc936e0311c797e77cf3e13bef9f32325)): ?>
<?php $component = $__componentOriginalc936e0311c797e77cf3e13bef9f32325; ?>
<?php unset($__componentOriginalc936e0311c797e77cf3e13bef9f32325); ?>
<?php endif; ?>

</div>
<script>
    window.addEventListener('modalPermisoLista', event => {
        $('#verPermisoLista').modal('show');
    });
</script><?php /**PATH C:\Users\TIC-HP\Sighov2_etapa2_nuevo\resources\views/livewire/Administracion/roles-permisos/modalPermisoLista.blade.php ENDPATH**/ ?>