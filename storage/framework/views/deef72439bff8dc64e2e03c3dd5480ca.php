<!-- Top Navbar - Tech Theme -->
<header class="bg-white/95 backdrop-blur-sm border-b border-tech-border shadow-sm flex-shrink-0 sticky top-0 z-10">
    <div class="flex items-center justify-between px-4 sm:px-6 py-3 sm:py-4">

        <!-- Left: Hamburger + Page Title -->
        <div class="flex items-center gap-3 sm:gap-4 min-w-0">
            <button
                @click="sidebarOpen = !sidebarOpen"
                class="lg:hidden p-2 rounded-xl text-tech-muted hover:bg-tech-light hover:text-tech-primary transition-all duration-200 active:scale-95 flex-shrink-0"
                aria-label="Toggle sidebar">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
                </svg>
            </button>

            <div class="min-w-0">
                <h2 class="text-sm sm:text-base font-semibold text-tech-dark truncate">
                    <?php echo e($pageTitle ?? 'Dashboard'); ?>

                </h2>
                <p class="text-xs text-tech-muted hidden sm:block truncate">
                    <?php echo e($pageSubtitle ?? 'Sistem Pendukung Keputusan Pemilihan Smartphone Terbaik'); ?>

                </p>
            </div>
        </div>

        <!-- Right: Actions -->
        <div class="flex items-center gap-2 sm:gap-3 flex-shrink-0">

            <!-- Date -->
            <div class="hidden lg:flex items-center gap-2 text-sm text-tech-muted bg-tech-light px-3 py-2 rounded-xl">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-tech-primary flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5" />
                </svg>
                <span class="whitespace-nowrap"><?php echo e(now()->setTimezone('Asia/Jakarta')->isoFormat('dddd, D MMMM Y')); ?></span>
            </div>

            <!-- User dropdown -->
            <div class="relative" x-data="{ userMenuOpen: false }">
                <button
                    @click="userMenuOpen = !userMenuOpen"
                    class="flex items-center gap-2 p-1.5 sm:pr-3 rounded-xl hover:bg-tech-light transition-all duration-200 active:scale-[0.98]"
                    aria-label="User menu">
                    <div class="w-8 h-8 rounded-xl bg-tech-gradient flex items-center justify-center flex-shrink-0">
                        <span class="text-white font-bold text-xs">
                            <?php echo e(strtoupper(substr(auth()->user()->name ?? 'A', 0, 1))); ?>

                        </span>
                    </div>
                    <div class="hidden md:block text-left">
                        <p class="text-sm font-semibold text-tech-dark leading-tight truncate max-w-[120px]"><?php echo e(auth()->user()->name ?? 'Admin'); ?></p>
                        <p class="text-xs text-tech-muted leading-tight">Administrator</p>
                    </div>
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-tech-muted hidden sm:block transition-transform duration-200" :class="userMenuOpen ? 'rotate-180' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5" />
                    </svg>
                </button>

                <!-- Dropdown Menu -->
                <div
                    x-show="userMenuOpen"
                    @click.outside="userMenuOpen = false"
                    x-transition:enter="transition ease-out duration-100"
                    x-transition:enter-start="opacity-0 scale-95"
                    x-transition:enter-end="opacity-100 scale-100"
                    x-transition:leave="transition ease-in duration-75"
                    x-transition:leave-start="opacity-100 scale-100"
                    x-transition:leave-end="opacity-0 scale-95"
                    class="absolute right-0 mt-2 w-52 bg-white rounded-2xl shadow-tech-lg border border-tech-border py-2 z-50"
                    style="display: none;">

                    <div class="px-4 py-2 border-b border-tech-border mb-1">
                        <p class="text-sm font-semibold text-tech-dark truncate"><?php echo e(auth()->user()->name ?? 'Admin'); ?></p>
                        <p class="text-xs text-tech-muted truncate"><?php echo e(auth()->user()->email ?? ''); ?></p>
                    </div>

                    <div class="border-t border-tech-border mt-1 pt-1">
                        <form method="POST" action="<?php echo e(route('logout')); ?>">
                            <?php echo csrf_field(); ?>
                            <button type="submit" class="flex items-center gap-3 w-full px-4 py-2.5 text-sm text-red-500 hover:bg-red-50 transition-colors duration-150">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15M12 9l-3 3m0 0l3 3m-3-3h12.75" />
                                </svg>
                                Logout
                            </button>
                        </form>
                    </div>
                </div>
            </div>

        </div>
    </div>
</header>
<?php /**PATH C:\SEMESTER 4\SPK\SPK Smartphone\resources\views/components/navbar.blade.php ENDPATH**/ ?>