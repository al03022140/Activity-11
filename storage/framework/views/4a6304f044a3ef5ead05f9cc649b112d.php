<?php $__env->startSection('titulo', 'Kits de Robótica'); ?>

<?php $__env->startSection('header'); ?>
    <h1>Kits de Robótica</h1>
    <a href="<?php echo e(route('robotics.create')); ?>" class="btn">Crear Nuevo Kit</a>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('contenido'); ?>
    <?php if(session('success')): ?>
        <div class="card">
            <?php echo e(session('success')); ?>

        </div>
    <?php endif; ?>

    <div class="card">
        <table style="width: 100%; border-collapse: collapse;">
            <thead>
                <tr>
                    <th style="padding: 12px; text-align: left; border-bottom: 2px solid black;">ID</th>
                    <th style="padding: 12px; text-align: left; border-bottom: 2px solid black;">Nombre</th>
                    <th style="padding: 12px; text-align: left; border-bottom: 2px solid black;">Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $kits; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $kit): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td style="padding: 12px; border-bottom: 1px solid black;"><?php echo e($kit->id); ?></td>
                        <td style="padding: 12px; border-bottom: 1px solid black;"><?php echo e($kit->name); ?></td>
                        <td style="padding: 12px; border-bottom: 1px solid black;">
                            <a href="<?php echo e(route('robotics.show', $kit->id)); ?>" style="margin-right: 10px;">Ver</a>
                            <a href="<?php echo e(route('robotics.edit', $kit->id)); ?>" style="margin-right: 10px;">Editar</a>
                            <form method="POST" action="<?php echo e(route('robotics.destroy', $kit->id)); ?>" style="display: inline;">
                                <?php echo csrf_field(); ?>
                                <?php echo method_field('DELETE'); ?>
                                <button type="submit" style="background: none; border: none; cursor: pointer;" onclick="return confirm('¿Estás seguro de que quieres eliminar este kit?')">
                                    Eliminar
                                </button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="3" style="padding: 12px; text-align: center;">
                            No hay kits de robótica registrados
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.plantilla', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\arley\OneDrive\Documentos\activity9\resources\views/robotics/index.blade.php ENDPATH**/ ?>