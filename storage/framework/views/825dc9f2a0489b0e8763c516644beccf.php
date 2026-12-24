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
<?php $component->withAttributes(['id' => 'modalVerCuenta','labelledby' => 'modalVerCuentalLabel','title' => ' LISTA CUENTAS CONTABLES']); ?>

        <div class="row">
            <div class ="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <div style="height: 400px; overflow-y: auto;">
                    <table class="tabla-celeste" style="width: 100%;">
                        <thead>
                            <tr>
                                <th> #</th>
                                <th> NRO. DE CUENTA</th>
                                <th> DESCRIPCIÓN</th>
                            </tr>
                        </thead>
                        <tbody>
                            <!--[if BLOCK]><![endif]--><?php $__currentLoopData = $datos; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <tr>
                                    <td scope="row" style="text-align:center;"><?php echo e($index + 1); ?></td>
                                    <td style="text-align:left;"><?php echo e($data['codigo']); ?></td>
                                    <td style="text-align:left;"><?php echo e($data['nombre']); ?></td>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><!--[if ENDBLOCK]><![endif]-->
                        </tbody>
                    </table>
                </div>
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
    document.addEventListener('verCuentaContable', function() {
        $('#modalVerCuenta').modal('show');
    });
</script>
<?php /**PATH C:\Users\TIC-HP\Sighov2_etapa2_nuevo\resources\views/livewire/farmacia/almacen-farmacia/medicamentos/modalVerCuentaContable.blade.php ENDPATH**/ ?>