<div>
    <?php if (isset($component)) { $__componentOriginalf8a660562a4701f25876a49df468f680 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalf8a660562a4701f25876a49df468f680 = $attributes; } ?>
<?php $component = App\View\Components\BigComponent::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('big-component'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(App\View\Components\BigComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['id' => 'editarFechaVencimientoModal','labelledby' => 'editarFechaVencimientoModalLabel','title' => 'MODIFICAR FECHA DE VENCIMIENTO','saveAction' => 'guardarFecha()']); ?>
        <div class="card-borde p-2">
            <div class="row">
                <div class="col-lg-6 col-md-12 col-sm-12 col-12">
                    <div class="cabecera">
                        <b>DETALLE DEL INGRESO</b>
                    </div>
                </div>
            </div>
            <div style="height: 0.5rem;"></div>
            <table class="tabla-ploma" style="width: 100%">
                <tr>
                    <td><b>FECHA DE INGRESO:</b> <?php echo e($fecha_ingreso_mostrar); ?> </td>
                    <td><b>TIPO DE INGRESO:</b> <?php echo e($tipo_proceso_editar); ?> </td>
                    <td><b>COD. INGRESO:</b> <?php echo e($nro_ingreso_literal_editar); ?> </td>
                </tr>
            </table>
        </div>
        <div style="height: 0.5rem;"></div>
        <div class="row">
            <div class ="col-lg-12 col-md-12 col-sm-12 col-12">
                <div style="max-height: 300px; overflow-y: auto; scrollbar-width: thin;">
                    <table class="table tabla-azul-oscuro">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>CÓDIGO</th>
                                <th>MEDICAMENTO</th>
                                <th>FORMA FARMACEUTICA</th>
                                <th>CONCENTRACIÓN</th>
                                <th>CANTIDAD</th>
                                <th>PRECIO UNITARIO</th>
                                <th>TOTAL</th>
                                <th>MARCA O PAIS ORIGEN</th>
                                <th>FECHA VENCIMIENTO</th>
                            </tr>
                        </thead>
                        <tbody>
                            <!--[if BLOCK]><![endif]--><?php if($medicamentosIngresoArray): ?>
                                <!--[if BLOCK]><![endif]--><?php $__currentLoopData = $medicamentosIngresoArray; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $medicamentoIngreso): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <tr>
                                        <td scope="row"><?php echo e($index + 1); ?></td>
                                        <td><?php echo e($medicamentoIngreso['codigo_medicamento']); ?></td>
                                        <td><?php echo e($medicamentoIngreso['nombre']); ?></td>
                                        <td><?php echo e($medicamentoIngreso['forma_farmaceutica']); ?></td>
                                        <td><?php echo e($medicamentoIngreso['concentracion']); ?></td>
                                        <td><?php echo e($medicamentoIngreso['cantidad']); ?></td>

                                        <td>
                                            <?php echo e('Bs ' . number_format($medicamentoIngreso['precio_unitario'], 2, ',', '.')); ?>

                                        </td>

                                        <td>
                                            <?php echo e('Bs ' . number_format($medicamentoIngreso['precio_total'], 2, ',', '.')); ?>

                                        </td>

                                        <td><?php echo e($medicamentoIngreso['pais_marca']); ?></td>
                                        <td style="min-width: 150px;">
                                            <input type="date" class="form-control form-control-sm"
                                                min = "<?php echo e($fecha_min_mes); ?>"
                                                wire:model="medicamentosIngresoArray.<?php echo e($index); ?>.fecha_vencimiento">
                                        </td>

                                    </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><!--[if ENDBLOCK]><![endif]-->
                            <?php else: ?>
                                <tr>
                                    <td colspan="8" style="text-align: center;">No hay medicamentos disponibles.
                                    </td>
                                </tr>
                            <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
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
</div>

<script>
    window.addEventListener('modalEditarFechaVencimiento', event => {
        $('#editarFechaVencimientoModal').modal('show');
    });

    function guardarFecha() {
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
                Livewire.dispatch('editarFechaVencimientoFunction');
                //$('#editarFechaVencimientoModal').modal('hide');
            }
        });


    }


    /*     document.addEventListener('editadoFecha', function() {
            Swal.fire({
                title: "Guardado!",
                text: "El ingreso fue registrado exitosamente.",
                icon: "success",
                showConfirmButton: false,
                allowOutsideClick: false,
                allowEscapeKey: false
            });
            $('#editarFechaVencimientoModal').modal('hide');
        }); */


    document.addEventListener('DOMContentLoaded', function() {
        Livewire.on('editadoFecha', function() {
            $('#editarFechaVencimientoModal').modal('hide');
            Swal.fire({
                title: "Ingreso actualizado",
                text: "Las fechas fueron modificadas satisfactoriamente",
                icon: "success"
            });
        });
    });
</script>
<?php /**PATH C:\Users\TIC-HP\Sighov2_etapa2_nuevo\resources\views/livewire/farmacia/almacen-farmacia/ingreso-medicamentos/modalEditarFechaVencimiento.blade.php ENDPATH**/ ?>