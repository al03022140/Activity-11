<?php $__env->startSection('titulo', 'Cursos'); ?>

<?php $__env->startSection('header'); ?>
    <h1>Cursos</h1>
    <?php if (isset($component)) { $__componentOriginald4c6978101b1c254eb70511d3c21c03f = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginald4c6978101b1c254eb70511d3c21c03f = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.action-button','data' => ['href' => ''.e(route('courses.create')).'']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('action-button'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['href' => ''.e(route('courses.create')).'']); ?>Crear Nuevo Curso <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginald4c6978101b1c254eb70511d3c21c03f)): ?>
<?php $attributes = $__attributesOriginald4c6978101b1c254eb70511d3c21c03f; ?>
<?php unset($__attributesOriginald4c6978101b1c254eb70511d3c21c03f); ?>
<?php endif; ?>
<?php if (isset($__componentOriginald4c6978101b1c254eb70511d3c21c03f)): ?>
<?php $component = $__componentOriginald4c6978101b1c254eb70511d3c21c03f; ?>
<?php unset($__componentOriginald4c6978101b1c254eb70511d3c21c03f); ?>
<?php endif; ?>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('contenido'); ?>
    <?php if(session('success')): ?>
        <?php if (isset($component)) { $__componentOriginal9a7cfb7f4bc7df860ad8d918fab7d327 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal9a7cfb7f4bc7df860ad8d918fab7d327 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.alert-message','data' => ['type' => 'success']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('alert-message'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['type' => 'success']); ?>
            <?php echo e(session('success')); ?>

         <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal9a7cfb7f4bc7df860ad8d918fab7d327)): ?>
<?php $attributes = $__attributesOriginal9a7cfb7f4bc7df860ad8d918fab7d327; ?>
<?php unset($__attributesOriginal9a7cfb7f4bc7df860ad8d918fab7d327); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal9a7cfb7f4bc7df860ad8d918fab7d327)): ?>
<?php $component = $__componentOriginal9a7cfb7f4bc7df860ad8d918fab7d327; ?>
<?php unset($__componentOriginal9a7cfb7f4bc7df860ad8d918fab7d327); ?>
<?php endif; ?>
    <?php endif; ?>

    <?php if (isset($component)) { $__componentOriginal50451f1e0b04fb740cb30a32f53f5734 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal50451f1e0b04fb740cb30a32f53f5734 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.content-card','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('content-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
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
     <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal50451f1e0b04fb740cb30a32f53f5734)): ?>
<?php $attributes = $__attributesOriginal50451f1e0b04fb740cb30a32f53f5734; ?>
<?php unset($__attributesOriginal50451f1e0b04fb740cb30a32f53f5734); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal50451f1e0b04fb740cb30a32f53f5734)): ?>
<?php $component = $__componentOriginal50451f1e0b04fb740cb30a32f53f5734; ?>
<?php unset($__componentOriginal50451f1e0b04fb740cb30a32f53f5734); ?>
<?php endif; ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.plantilla', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\arley\OneDrive\Documentos\activity11\resources\views/courses/index.blade.php ENDPATH**/ ?>