<div class="">
    
    <?php if (isset($component)) { $__componentOriginal8be5f430792e886e5793ea4976d1d50c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal8be5f430792e886e5793ea4976d1d50c = $attributes; } ?>
<?php $component = App\View\Components\AgregarButton::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('agregar-button'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(App\View\Components\AgregarButton::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['data-toggle' => 'modal','data-target' => '#exModal']); ?>AGREGAR ROL <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal8be5f430792e886e5793ea4976d1d50c)): ?>
<?php $attributes = $__attributesOriginal8be5f430792e886e5793ea4976d1d50c; ?>
<?php unset($__attributesOriginal8be5f430792e886e5793ea4976d1d50c); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal8be5f430792e886e5793ea4976d1d50c)): ?>
<?php $component = $__componentOriginal8be5f430792e886e5793ea4976d1d50c; ?>
<?php unset($__componentOriginal8be5f430792e886e5793ea4976d1d50c); ?>
<?php endif; ?>
    
        <!-- esto es iniciando el registro en un modal -->
    <?php if (isset($component)) { $__componentOriginal293d4768992308b211aef25a674a7dff = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal293d4768992308b211aef25a674a7dff = $attributes; } ?>
<?php $component = App\View\Components\SmallModal::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('small-modal'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(App\View\Components\SmallModal::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['id' => 'exModal','labelledby' => 'exModalLabel','title' => 'AGREGAR ROL','saveAction' => 'confirmSaveRol()']); ?>
    <div class="form-group">
            <p class="h5"><em>Complete los datos.</em></p>
            <div class="row mb-6">
                <label for="permiso" class="col-sm-3 col-form-label">ROL:</label>
                <div class="col-sm-12">
                    <input type="text" class="form-control" wire:model="name" placeholder ='Introduzca un nuevo rol'>
                </div>
            </div> 
        </div>
     <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal293d4768992308b211aef25a674a7dff)): ?>
<?php $attributes = $__attributesOriginal293d4768992308b211aef25a674a7dff; ?>
<?php unset($__attributesOriginal293d4768992308b211aef25a674a7dff); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal293d4768992308b211aef25a674a7dff)): ?>
<?php $component = $__componentOriginal293d4768992308b211aef25a674a7dff; ?>
<?php unset($__componentOriginal293d4768992308b211aef25a674a7dff); ?>
<?php endif; ?>

    <script>
        // Función para guardar los datos
        function saveDataRol() {
            // Llama al método save() del componente Livewire
            Livewire.dispatch('save');
             // Emitir el evento 'actualizarTabla' para actualizar la tabla PowerGrid
            // Cierra el modal con el id "exampleModal"
            $('#exModal').modal('hide');

        }

        // Función para mostrar la alerta de confirmación
        function confirmSaveRol() {
            Swal.fire({
                title: '¿Estás seguro de guardar?',
                text: "Se registrarán los datos ingresados.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Sí, guardar',
                cancelButtonText: 'No, cancelar'
            }).then((result) => {
                if (result.isConfirmed) {
                    // Si el usuario confirma, llama a la función saveData()
                    saveDataRol();

                }
            });
        }
        //fucniona de exito 
        function showSuccessAlertRol() {
            Swal.fire({
                title: "Guardado!",
                text: "Se registro exitosamente.",
                icon: "success"

            });
        }

        function showCancelAlertRol() {
            Swal.fire({
                title: "Verifica todos los datos!",
                text: "Se cancelo el registro",
                icon: "error"

            });
        }

        function rolYaExiste() {
            Swal.fire({
                title: "Ya existe un rol con ese nombre",
                text: "Se cancelo el registro",
                icon: "error"

            });
        }

        document.addEventListener('CreadaRegisterRoles', function() {
            // Cierra el modal con el id "exampleModal"
            showSuccessAlertRol();
        });
        document.addEventListener('CanceladoRegisterRoles', function() {
            // Cierra el modal con el id "exampleModal"
            showCancelAlertRol();
        });
        document.addEventListener('RolExiste', function() {
            rolYaExiste();
        });
    </script>
</div>
    <?php /**PATH C:\Users\TIC-HP\Sighov2_etapa2_nuevo\resources\views/livewire/Administracion/roles-permisos/roles-permisos-register.blade.php ENDPATH**/ ?>