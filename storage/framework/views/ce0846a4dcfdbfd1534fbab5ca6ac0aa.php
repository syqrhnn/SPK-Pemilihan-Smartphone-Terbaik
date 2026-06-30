<!DOCTYPE html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">

    <title><?php echo e(config('app.name', 'SPK Smartphone')); ?> - <?php echo e($title ?? 'Dashboard'); ?></title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- App CSS & JS -->
    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>

    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
</head>
<body class="bg-tech-bg font-sans antialiased">

    
    <?php if(session('success')): ?>
        <?php if (isset($component)) { $__componentOriginal9de07725e9f48980d548638aeaaa022b = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal9de07725e9f48980d548638aeaaa022b = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.ui.toast-alert','data' => ['type' => 'success','message' => session('success')]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('ui.toast-alert'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['type' => 'success','message' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(session('success'))]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal9de07725e9f48980d548638aeaaa022b)): ?>
<?php $attributes = $__attributesOriginal9de07725e9f48980d548638aeaaa022b; ?>
<?php unset($__attributesOriginal9de07725e9f48980d548638aeaaa022b); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal9de07725e9f48980d548638aeaaa022b)): ?>
<?php $component = $__componentOriginal9de07725e9f48980d548638aeaaa022b; ?>
<?php unset($__componentOriginal9de07725e9f48980d548638aeaaa022b); ?>
<?php endif; ?>
    <?php endif; ?>
    <?php if(session('error')): ?>
        <?php if (isset($component)) { $__componentOriginal9de07725e9f48980d548638aeaaa022b = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal9de07725e9f48980d548638aeaaa022b = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.ui.toast-alert','data' => ['type' => 'error','message' => session('error')]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('ui.toast-alert'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['type' => 'error','message' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(session('error'))]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal9de07725e9f48980d548638aeaaa022b)): ?>
<?php $attributes = $__attributesOriginal9de07725e9f48980d548638aeaaa022b; ?>
<?php unset($__attributesOriginal9de07725e9f48980d548638aeaaa022b); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal9de07725e9f48980d548638aeaaa022b)): ?>
<?php $component = $__componentOriginal9de07725e9f48980d548638aeaaa022b; ?>
<?php unset($__componentOriginal9de07725e9f48980d548638aeaaa022b); ?>
<?php endif; ?>
    <?php endif; ?>
    <?php if(session('warning')): ?>
        <?php if (isset($component)) { $__componentOriginal9de07725e9f48980d548638aeaaa022b = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal9de07725e9f48980d548638aeaaa022b = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.ui.toast-alert','data' => ['type' => 'warning','message' => session('warning')]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('ui.toast-alert'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['type' => 'warning','message' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(session('warning'))]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal9de07725e9f48980d548638aeaaa022b)): ?>
<?php $attributes = $__attributesOriginal9de07725e9f48980d548638aeaaa022b; ?>
<?php unset($__attributesOriginal9de07725e9f48980d548638aeaaa022b); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal9de07725e9f48980d548638aeaaa022b)): ?>
<?php $component = $__componentOriginal9de07725e9f48980d548638aeaaa022b; ?>
<?php unset($__componentOriginal9de07725e9f48980d548638aeaaa022b); ?>
<?php endif; ?>
    <?php endif; ?>
    <?php if(session('info')): ?>
        <?php if (isset($component)) { $__componentOriginal9de07725e9f48980d548638aeaaa022b = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal9de07725e9f48980d548638aeaaa022b = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.ui.toast-alert','data' => ['type' => 'info','message' => session('info')]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('ui.toast-alert'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['type' => 'info','message' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(session('info'))]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal9de07725e9f48980d548638aeaaa022b)): ?>
<?php $attributes = $__attributesOriginal9de07725e9f48980d548638aeaaa022b; ?>
<?php unset($__attributesOriginal9de07725e9f48980d548638aeaaa022b); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal9de07725e9f48980d548638aeaaa022b)): ?>
<?php $component = $__componentOriginal9de07725e9f48980d548638aeaaa022b; ?>
<?php unset($__componentOriginal9de07725e9f48980d548638aeaaa022b); ?>
<?php endif; ?>
    <?php endif; ?>

<div x-data="{ sidebarOpen: false }" class="flex h-screen overflow-hidden">

    <!-- Sidebar Overlay (mobile) -->
    <div
        x-show="sidebarOpen"
        x-transition:enter="transition-opacity ease-linear duration-300"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="transition-opacity ease-linear duration-300"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        @click="sidebarOpen = false"
        class="fixed inset-0 z-20 bg-black/50 lg:hidden"
        style="display: none;">
    </div>

    <!-- Sidebar -->
    <aside
        :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
        class="fixed inset-y-0 left-0 z-30 w-64 bg-tech-gradient transform transition-transform duration-300 ease-in-out lg:translate-x-0 lg:static lg:inset-0 flex-shrink-0">
        <?php echo $__env->make('components.sidebar', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    </aside>

    <!-- Main Content Area -->
    <div class="flex flex-col flex-1 overflow-hidden">

        <!-- Top Navbar -->
        <?php echo $__env->make('components.navbar', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

        <!-- Page Content -->
        <main class="flex-1 overflow-y-auto p-4 sm:p-6 lg:p-8 3xl:p-10">
            <?php echo e($slot); ?>

        </main>

    </div>
</div>

    <?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html>
<?php /**PATH C:\SEMESTER 4\SPK\SPK Smartphone\resources\views/layouts/app.blade.php ENDPATH**/ ?>