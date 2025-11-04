<!DOCTYPE html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">

        <title><?php echo e(config('app.name', 'CursoTec')); ?></title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
    </head>
    <body class="font-sans antialiased">
        <div class="min-h-screen bg-gray-100 flex flex-col">
            <?php echo $__env->make('layouts.navigation', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

            <!-- Page Heading -->
            <?php if (! empty(trim($__env->yieldContent('header')))): ?>
                <header class="bg-white shadow">
                    <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                        <?php echo $__env->yieldContent('header'); ?>
                    </div>
                </header>
            <?php endif; ?>

            <!-- Page Content -->
            <main class="flex-grow">
                <?php echo $__env->yieldContent('contenido'); ?>
            </main>

            <!-- Footer -->
            <footer class="bg-gray-800 text-white py-8 mt-auto">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                        <div>
                            <h3 class="text-lg font-semibold mb-4">CursoTec</h3>
                            <p class="text-gray-300">
                                Plataforma educativa para la gestión de cursos y kits de robótica.
                            </p>
                        </div>
                        <div>
                            <h3 class="text-lg font-semibold mb-4">Enlaces Rápidos</h3>
                            <ul class="space-y-2">
                                <li><a href="<?php echo e(route('dashboard')); ?>" class="text-gray-300 hover:text-white">Dashboard</a></li>
                                <li><a href="<?php echo e(route('courses.index')); ?>" class="text-gray-300 hover:text-white">Cursos</a></li>
                                <li><a href="<?php echo e(route('robotics.index')); ?>" class="text-gray-300 hover:text-white">Kits de Robótica</a></li>
                                <li><a href="<?php echo e(route('users.index')); ?>" class="text-gray-300 hover:text-white">Usuarios</a></li>
                            </ul>
                        </div>
                        <div>
                            <h3 class="text-lg font-semibold mb-4">Contacto</h3>
                            <p class="text-gray-300">
                                Email: info@cursotec.com<br>
                                Teléfono: +1 (555) 123-4567
                            </p>
                        </div>
                    </div>
                    <div class="border-t border-gray-700 mt-8 pt-8 text-center">
                        <p class="text-gray-300">
                            &copy; <?php echo e(date('Y')); ?> CursoTec. Todos los derechos reservados.
                        </p>
                    </div>
                </div>
            </footer>
        </div>
    </body>
</html><?php /**PATH C:\Users\arley\OneDrive\Documentos\activity9\resources\views/layouts/cursotec.blade.php ENDPATH**/ ?>