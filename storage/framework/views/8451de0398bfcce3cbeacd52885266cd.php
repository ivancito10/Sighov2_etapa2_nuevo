<?php if (isset($component)) { $__componentOriginalf8a660562a4701f25876a49df468f680 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalf8a660562a4701f25876a49df468f680 = $attributes; } ?>
<?php $component = App\View\Components\BigComponent::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('big-component'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(App\View\Components\BigComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['id' => 'modalPdfPosicion','labelledby' => 'modalPdfPosicionLabel','title' => 'POSICION DE PDF','saveAction' => '']); ?>
    
    
    <?php
$__split = function ($name, $params = []) {
    return [$name, $params];
};
[$__name, $__params] = $__split('Administracion.pruebas-formales-ejecucion-codigo.pdf-posicion');

$__html = app('livewire')->mount($__name, $__params, 'lw-380023424-0', $__slots ?? [], get_defined_vars());

echo $__html;

unset($__html);
unset($__name);
unset($__params);
unset($__split);
if (isset($__slots)) unset($__slots);
?>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalf8a660562a4701f25876a49df468f680)): ?>
<?php $attributes = $__attributesOriginalf8a660562a4701f25876a49df468f680; ?>
<?php unset($__attributesOriginalf8a660562a4701f25876a49df468f680); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalf8a660562a4701f25876a49df468f680)): ?>
<?php $component = $__componentOriginalf8a660562a4701f25876a49df468f680; ?>
<?php unset($__componentOriginalf8a660562a4701f25876a49df468f680); ?>
<?php endif; ?>
<script>
    document.addEventListener('abrirModalPdfPosicion', function() {
        $('#modalPdfPosicion').modal('show');
    })
</script>
<?php /**PATH C:\Users\TIC-HP\Sighov2_etapa2_nuevo\resources\views/livewire/Administracion/pruebas-formales-ejecucion-codigo/modalPdfPosision.blade.php ENDPATH**/ ?>