<?php $__env->startSection('titulo', 'Cursos'); ?>

<?php $__env->startSection('header'); ?>
    <h1>Cursos</h1>
    <a href="<?php echo e(route('courses.create')); ?>" class="btn">Crear Nuevo Curso</a>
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
                    <th style="padding: 12px; text-align: left; border-bottom: 2px solid black;">Código</th>
                    <th style="padding: 12px; text-align: left; border-bottom: 2px solid black;">Nombre</th>
                    <th style="padding: 12px; text-align: left; border-bottom: 2px solid black;">Créditos</th>
                    <th style="padding: 12px; text-align: left; border-bottom: 2px solid black;">Semestre</th>
                    <th style="padding: 12px; text-align: left; border-bottom: 2px solid black;">Kit de Robótica</th>
                    <th style="padding: 12px; text-align: left; border-bottom: 2px solid black;">Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $courses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $course): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td style="padding: 12px; border-bottom: 1px solid black;"><?php echo e($course->code); ?></td>
                        <td style="padding: 12px; border-bottom: 1px solid black;"><?php echo e($course->name); ?></td>
                        <td style="padding: 12px; border-bottom: 1px solid black;"><?php echo e($course->credits); ?></td>
                        <td style="padding: 12px; border-bottom: 1px solid black;"><?php echo e($course->semester); ?></td>
                        <td style="padding: 12px; border-bottom: 1px solid black;"><?php echo e($course->roboticsKit ? $course->roboticsKit->name : 'N/A'); ?></td>
                        <td style="padding: 12px; border-bottom: 1px solid black;">
                            <a href="<?php echo e(route('courses.show', $course->id)); ?>" style="margin-right: 10px;">Ver</a>
                            <a href="<?php echo e(route('courses.edit', $course->id)); ?>" style="margin-right: 10px;">Editar</a>
                            <form action="<?php echo e(route('courses.destroy', $course->id)); ?>" method="POST" style="display: inline;">
                                <?php echo csrf_field(); ?>
                                <?php echo method_field('DELETE'); ?>
                                <button type="submit" style="background: none; border: none; cursor: pointer;" onclick="return confirm('¿Estás seguro de eliminar este curso?')">
                                    Eliminar
                                </button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="6" style="padding: 12px; text-align: center;">
                            No hay cursos registrados.
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.plantilla', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\arley\OneDrive\Documentos\activity9\resources\views/courses/index.blade.php ENDPATH**/ ?>