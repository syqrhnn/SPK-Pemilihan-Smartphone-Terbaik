<?php if (isset($component)) { $__componentOriginal69dc84650370d1d4dc1b42d016d7226b = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal69dc84650370d1d4dc1b42d016d7226b = $attributes; } ?>
<?php $component = App\View\Components\GuestLayout::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('guest-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\GuestLayout::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
    <!-- Logo & Title -->
    <div class="mb-8 text-center">
        <div class="w-16 h-16 bg-white/20 rounded-2xl flex items-center justify-center mx-auto mb-4">
            <svg class="w-9 h-9 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 1.5H8.25A2.25 2.25 0 006 3.75v16.5a2.25 2.25 0 002.25 2.25h7.5A2.25 2.25 0 0018 20.25V3.75a2.25 2.25 0 00-2.25-2.25H13.5m-3 0V3h3V1.5m-3 0h3m-3 15.75h3" />
            </svg>
        </div>
        <h1 class="text-2xl font-bold text-white">SPK Smartphone</h1>
        <p class="text-indigo-200 text-sm mt-1">Sistem Pendukung Keputusan · Metode SAW</p>
    </div>

    <!-- Login Card -->
    <div class="w-full sm:max-w-md mx-4">
        <div class="bg-white rounded-3xl shadow-tech-xl p-8">
            <h2 class="text-xl font-bold text-tech-dark mb-1">Selamat Datang 👋</h2>
            <p class="text-sm text-tech-muted mb-6">Masuk untuk mengelola data dan perhitungan SAW</p>

            <!-- Session Status -->
            <?php if(session('status')): ?>
                <div class="mb-4 p-3 bg-green-50 border border-green-200 rounded-xl text-sm text-green-700">
                    <?php echo e(session('status')); ?>

                </div>
            <?php endif; ?>

            <form method="POST" action="<?php echo e(route('login')); ?>" class="space-y-5">
                <?php echo csrf_field(); ?>

                <!-- Email -->
                <div>
                    <label class="form-label" for="email">Email</label>
                    <input id="email" type="email" name="email" value="<?php echo e(old('email')); ?>"
                           class="form-input" autocomplete="username" autofocus required
                           placeholder="admin@spksmartphone.com">
                    <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <p class="text-red-500 text-xs mt-1"><?php echo e($message); ?></p>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>

                <!-- Password -->
                <div>
                    <label class="form-label" for="password">Password</label>
                    <input id="password" type="password" name="password"
                           class="form-input" autocomplete="current-password" required
                           placeholder="••••••••">
                    <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <p class="text-red-500 text-xs mt-1"><?php echo e($message); ?></p>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>

                <!-- Remember Me -->
                <div class="flex items-center gap-2">
                    <input type="checkbox" name="remember" id="remember"
                           class="w-4 h-4 rounded text-tech-primary focus:ring-tech-primary">
                    <label for="remember" class="text-sm text-tech-muted">Ingat saya</label>
                </div>

                <!-- Submit -->
                <button type="submit" class="btn-primary w-full justify-center py-3 text-base">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15m3 0l3-3m0 0l-3-3m3 3H9" />
                    </svg>
                    Masuk ke Sistem
                </button>
            </form>

            <!-- Demo credentials -->
            <div class="mt-6 p-4 bg-tech-light rounded-2xl border border-tech-border">
                <p class="text-xs font-semibold text-tech-dark mb-2">Demo Akun:</p>
                <div class="space-y-1 text-xs text-tech-muted font-mono">
                    <p>📧 admin@spksmartphone.com</p>
                    <p>🔑 password</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <p class="mt-6 text-indigo-300 text-xs text-center">
        SPK Pemilihan Smartphone Terbaik · Metode SAW · <?php echo e(now()->year); ?>

    </p>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal69dc84650370d1d4dc1b42d016d7226b)): ?>
<?php $attributes = $__attributesOriginal69dc84650370d1d4dc1b42d016d7226b; ?>
<?php unset($__attributesOriginal69dc84650370d1d4dc1b42d016d7226b); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal69dc84650370d1d4dc1b42d016d7226b)): ?>
<?php $component = $__componentOriginal69dc84650370d1d4dc1b42d016d7226b; ?>
<?php unset($__componentOriginal69dc84650370d1d4dc1b42d016d7226b); ?>
<?php endif; ?>
<?php /**PATH C:\SEMESTER 4\SPK\SPK Smartphone\resources\views/auth/login.blade.php ENDPATH**/ ?>