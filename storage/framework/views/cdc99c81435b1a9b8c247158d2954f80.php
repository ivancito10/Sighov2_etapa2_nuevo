<?php if (isset($component)) { $__componentOriginalc51ec7756fbe67b71c9ffaec97055e5f = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalc51ec7756fbe67b71c9ffaec97055e5f = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.small-ver-modal','data' => ['id' => 'asignarPermisos','labelledby' => 'asignarPermisosLabel','title' => ' VER PERMISOS ASIGNADOS ']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('small-ver-modal'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['id' => 'asignarPermisos','labelledby' => 'asignarPermisosLabel','title' => ' VER PERMISOS ASIGNADOS ']); ?>
<!-- AHORA ESTE ES EL MODAL PARA VER LOS PERMISOS ASIGNADOS A UN ROL -->
    <div class="row">
        <div class="col-lg-12">
            <div class="row">
                <input type="text" class="form-control" aria-label="Username"
                    aria-describedby="basic-addon1" wire:model="name"
                    style="background-color:#f2f3f4">
            </div>
            <br>
            <div class="row">
                <div class="col-lg-12">
                    <p style="background-color:#dc7633 ; color:white; text-align:center;">
                        <b> PERMISOS ASIGNADOS</b> </p>
                        <div class="scroll-container-especialista" style="max-height: 350px; overflow-y: auto;">
                            <!--[if BLOCK]><![endif]--><?php $__currentLoopData = $this->lista_permisos; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $permiso): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <div style="display: flex; align-items: center; margin-bottom: 5px;">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-check-lg" viewBox="0 0 16 16" style="margin-right: 8px;color:green">
                                    <path d="M12.736 3.97a.733.733 0 0 1 1.047 0c.286.289.29.756.01 1.05L7.88 12.01a.733.733 0 0 1-1.065.02L3.217 8.384a.757.757 0 0 1 0-1.06.733.733 0 0 1 1.047 0l3.052 3.093 5.4-6.425z"/>
                                    </svg>
                                    <?php echo e($permiso->name); ?>

                                </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><!--[if ENDBLOCK]><![endif]-->
                        </div>
                    
                </div>
            </div>
        </div>
    </div>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalc51ec7756fbe67b71c9ffaec97055e5f)): ?>
<?php $attributes = $__attributesOriginalc51ec7756fbe67b71c9ffaec97055e5f; ?>
<?php unset($__attributesOriginalc51ec7756fbe67b71c9ffaec97055e5f); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalc51ec7756fbe67b71c9ffaec97055e5f)): ?>
<?php $component = $__componentOriginalc51ec7756fbe67b71c9ffaec97055e5f; ?>
<?php unset($__componentOriginalc51ec7756fbe67b71c9ffaec97055e5f); ?>
<?php endif; ?>

<script>
    window.addEventListener('asignarPermisosModal', event => {

        $('#asignarPermisos').modal('show');
    });
</script><?php /**PATH C:\Users\TIC-HP\Sighov2_etapa2_nuevo\resources\views/livewire/Administracion/roles-permisos/modalAsignarPermisos.blade.php ENDPATH**/ ?>