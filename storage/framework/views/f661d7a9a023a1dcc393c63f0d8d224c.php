<div>
    <?php if (isset($component)) { $__componentOriginal42f7802344f99fa921e92170309350c5 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal42f7802344f99fa921e92170309350c5 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.modal-sin-footer','data' => ['id' => 'registroSignosVitalesModal','labelledby' => 'registroSignosVitalesModalLabel','title' => 'REGISTRO DE SIGNOS VITALES']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('modal-sin-footer'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['id' => 'registroSignosVitalesModal','labelledby' => 'registroSignosVitalesModalLabel','title' => 'REGISTRO DE SIGNOS VITALES']); ?>
        <?php
$__split = function ($name, $params = []) {
    return [$name, $params];
};
[$__name, $__params] = $__split('atencion-medica.enfermeria.signos-vitales.signos-vitales-register');

$__html = app('livewire')->mount($__name, $__params, 'lw-970023561-0', $__slots ?? [], get_defined_vars());

echo $__html;

unset($__html);
unset($__name);
unset($__params);
unset($__split);
if (isset($__slots)) unset($__slots);
?>
     <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal42f7802344f99fa921e92170309350c5)): ?>
<?php $attributes = $__attributesOriginal42f7802344f99fa921e92170309350c5; ?>
<?php unset($__attributesOriginal42f7802344f99fa921e92170309350c5); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal42f7802344f99fa921e92170309350c5)): ?>
<?php $component = $__componentOriginal42f7802344f99fa921e92170309350c5; ?>
<?php unset($__componentOriginal42f7802344f99fa921e92170309350c5); ?>
<?php endif; ?>
</div>


<script>
    window.addEventListener('modalRegistrarSignosVitales', event => {
        $('#registroSignosVitalesModal').modal('show');
    });

    window.addEventListener('cerrarModalRegistrarNuevoMedicamento', event => {
        $('#registroMedicamentoModal').modal('hide');
    });
</script>
<?php /**PATH C:\Users\TIC-HP\Sighov2_etapa2_nuevo\resources\views/livewire/atencion-medica/enfermeria/signos-vitales/modalRegisterSignosVitales.blade.php ENDPATH**/ ?>