<?php if (isset($component)) { $__componentOriginal9ac128a9029c0e4701924bd2d73d7f54 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54 = $attributes; } ?>
<?php $component = App\View\Components\AppLayout::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('app-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\AppLayout::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
     <?php $__env->slot('title', null, []); ?> Dashboard <?php $__env->endSlot(); ?>

    
    <div class="mb-6">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h1 class="page-title flex items-center gap-2">
                    <span class="text-tech-gradient">SPK Smartphone</span>
                </h1>
                <p class="page-subtitle">Sistem Pendukung Keputusan Pemilihan Smartphone Terbaik untuk Anak Muda</p>
            </div>
            <div class="flex items-center gap-2">
                <span class="badge-tech text-xs px-3 py-1.5">Metode SAW</span>
                <span class="badge bg-violet-100 text-violet-700 text-xs px-3 py-1.5"><?php echo e(now()->format('Y')); ?></span>
            </div>
        </div>
    </div>

    
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        <div class="stat-card animate-fade-in-up stagger-1">
            <div class="stat-icon bg-indigo-100">
                <svg class="w-6 h-6 text-indigo-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 1.5H8.25A2.25 2.25 0 006 3.75v16.5a2.25 2.25 0 002.25 2.25h7.5A2.25 2.25 0 0018 20.25V3.75a2.25 2.25 0 00-2.25-2.25H13.5m-3 0V3h3V1.5m-3 0h3m-3 15.75h3" />
                </svg>
            </div>
            <div>
                <p class="text-xs text-tech-muted font-medium uppercase tracking-wide">Total Smartphone</p>
                <p class="text-2xl font-bold text-tech-dark stat-value" data-count="<?php echo e($stats['total_phone']); ?>"><?php echo e($stats['total_phone']); ?></p>
            </div>
        </div>

        <div class="stat-card animate-fade-in-up stagger-2">
            <div class="stat-icon bg-violet-100">
                <svg class="w-6 h-6 text-violet-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 6.75h12M8.25 12h12m-12 5.25h12M3.75 6.75h.007v.008H3.75V6.75zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z" />
                </svg>
            </div>
            <div>
                <p class="text-xs text-tech-muted font-medium uppercase tracking-wide">Total Kriteria</p>
                <p class="text-2xl font-bold text-tech-dark stat-value" data-count="<?php echo e($stats['total_kriteria']); ?>"><?php echo e($stats['total_kriteria']); ?></p>
            </div>
        </div>

        <div class="stat-card animate-fade-in-up stagger-3">
            <div class="stat-icon bg-cyan-100">
                <svg class="w-6 h-6 text-cyan-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </div>
            <div>
                <p class="text-xs text-tech-muted font-medium uppercase tracking-wide">Sudah Dinilai</p>
                <p class="text-2xl font-bold text-tech-dark stat-value" data-count="<?php echo e($stats['total_scored']); ?>"><?php echo e($stats['total_scored']); ?></p>
            </div>
        </div>

        <div class="stat-card animate-fade-in-up stagger-4">
            <div class="stat-icon bg-green-100">
                <svg class="w-6 h-6 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 18.75h-9m9 0a3 3 0 013 3h-15a3 3 0 013-3m9 0v-3.375c0-.621-.503-1.125-1.125-1.125h-.871M7.5 18.75v-3.375c0-.621.504-1.125 1.125-1.125h.872m5.007 0H9.497" />
                </svg>
            </div>
            <div>
                <p class="text-xs text-tech-muted font-medium uppercase tracking-wide">Terbaik</p>
                <p class="text-sm font-bold text-tech-dark truncate max-w-[120px]" title="<?php echo e($stats['best_phone_name']); ?>">
                    <?php echo e($stats['best_phone_name'] !== '-' ? \Illuminate\Support\Str::limit($stats['best_phone_name'], 14) : '-'); ?>

                </p>
                <?php if($stats['top_score']): ?>
                    <p class="text-xs text-green-600 font-semibold"><?php echo e(number_format($stats['top_score'], 4)); ?></p>
                <?php endif; ?>
            </div>
        </div>
    </div>

    
    <?php if($bestPhone && $bestPhone->smartphone): ?>
    <div class="card mb-6 bg-tech-gradient text-white border-0 animate-fade-in-up">
        <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
            <div class="flex items-center gap-4">
                <div class="w-14 h-14 bg-white/20 rounded-2xl flex items-center justify-center flex-shrink-0">
                    <svg class="w-8 h-8 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 1.5H8.25A2.25 2.25 0 006 3.75v16.5a2.25 2.25 0 002.25 2.25h7.5A2.25 2.25 0 0018 20.25V3.75a2.25 2.25 0 00-2.25-2.25H13.5m-3 0V3h3V1.5m-3 0h3m-3 15.75h3" />
                    </svg>
                </div>
                <div>
                    <p class="text-indigo-200 text-xs font-medium uppercase tracking-wider mb-0.5">🏆 Smartphone Terbaik</p>
                    <h3 class="text-xl font-bold"><?php echo e($bestPhone->smartphone->name); ?></h3>
                    <p class="text-indigo-200 text-sm"><?php echo e($bestPhone->smartphone->brand); ?> · Rank #1 SAW</p>
                </div>
            </div>
            <div class="text-right">
                <p class="text-indigo-200 text-xs font-medium uppercase tracking-wider">Skor Preferensi</p>
                <p class="text-3xl font-bold"><?php echo e(number_format($bestPhone->final_score, 4)); ?></p>
                <a href="<?php echo e(route('ranking.index')); ?>" class="inline-flex items-center gap-1 mt-2 text-xs text-white/80 hover:text-white transition-colors">
                    Lihat semua ranking
                    <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                    </svg>
                </a>
            </div>
        </div>
    </div>
    <?php endif; ?>

    
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
        <!-- Ranking Chart -->
        <div class="card animate-fade-in-up">
            <h3 class="text-base font-semibold text-tech-dark mb-4 flex items-center gap-2">
                <span class="w-2 h-2 rounded-full bg-tech-primary"></span>
                Ranking Smartphone (SAW)
            </h3>
            <?php if(count($rankingChart['data']) > 0): ?>
                <div class="relative h-64">
                    <canvas id="rankingChart"></canvas>
                </div>
            <?php else: ?>
                <div class="h-64 flex items-center justify-center text-tech-muted text-sm">
                    Belum ada data ranking. Jalankan perhitungan SAW terlebih dahulu.
                </div>
            <?php endif; ?>
        </div>

        <!-- Weight Chart -->
        <div class="card animate-fade-in-up stagger-2">
            <h3 class="text-base font-semibold text-tech-dark mb-4 flex items-center gap-2">
                <span class="w-2 h-2 rounded-full bg-tech-accent"></span>
                Bobot Kriteria
            </h3>
            <div class="relative h-64">
                <canvas id="weightChart"></canvas>
            </div>
        </div>
    </div>

    
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

        <!-- Insights -->
        <div class="card animate-fade-in-up">
            <h3 class="text-base font-semibold text-tech-dark mb-4 flex items-center gap-2">
                <span class="w-2 h-2 rounded-full bg-violet-500"></span>
                Insight Sistem
            </h3>
            <div class="space-y-3">
                <?php $__empty_1 = true; $__currentLoopData = $insights; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $insight): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <div class="flex items-start gap-3 p-3 bg-tech-light rounded-xl">
                    <span class="badge-tech text-xs flex-shrink-0"><?php echo e($insight['badge']); ?></span>
                    <p class="text-sm text-tech-dark"><?php echo e($insight['text']); ?></p>
                </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <p class="text-sm text-tech-muted text-center py-4">Belum ada insight tersedia.</p>
                <?php endif; ?>
            </div>
        </div>

        <!-- Recent Activity -->
        <div class="card animate-fade-in-up stagger-2">
            <h3 class="text-base font-semibold text-tech-dark mb-4 flex items-center gap-2">
                <span class="w-2 h-2 rounded-full bg-cyan-500"></span>
                Aktivitas Terkini
            </h3>
            <div class="space-y-3">
                <?php $__empty_1 = true; $__currentLoopData = $recentActivity; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $act): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <div class="flex items-start gap-3 p-3 bg-tech-light rounded-xl">
                    <div class="w-8 h-8 rounded-lg bg-indigo-100 flex items-center justify-center flex-shrink-0">
                        <svg class="w-4 h-4 text-indigo-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 1.5H8.25A2.25 2.25 0 006 3.75v16.5a2.25 2.25 0 002.25 2.25h7.5A2.25 2.25 0 0018 20.25V3.75a2.25 2.25 0 00-2.25-2.25H13.5m-3 0V3h3V1.5m-3 0h3" />
                        </svg>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-medium text-tech-dark truncate"><?php echo e($act['label']); ?></p>
                        <p class="text-xs text-tech-muted"><?php echo e($act['sub']); ?> · <?php echo e($act['time']); ?></p>
                    </div>
                </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <p class="text-sm text-tech-muted text-center py-4">Belum ada aktivitas terbaru.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>

    
    <div class="mt-6 card animate-fade-in-up">
        <h3 class="text-base font-semibold text-tech-dark mb-4">Aksi Cepat</h3>
        <div class="flex flex-wrap gap-3">
            <a href="<?php echo e(route('smartphone.create')); ?>" class="btn-primary">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                </svg>
                Tambah Smartphone
            </a>
            <a href="<?php echo e(route('saw.index')); ?>" class="btn-secondary">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 15.75V18m-7.5-6.75h.008v.008H8.25v-.008z" />
                </svg>
                Input Penilaian
            </a>
            <a href="<?php echo e(route('ranking.index')); ?>" class="btn-outline">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 18.75h-9m9 0a3 3 0 013 3h-15a3 3 0 013-3m9 0v-3.375" />
                </svg>
                Lihat Ranking
            </a>
        </div>
    </div>

    <?php $__env->startPush('scripts'); ?>
    <script>
        <?php if(count($rankingChart['data']) > 0): ?>
        // Ranking Chart
        new Chart(document.getElementById('rankingChart'), {
            type: 'bar',
            data: {
                labels: <?php echo json_encode($rankingChart['labels']); ?>,
                datasets: [{
                    label: 'Skor SAW',
                    data: <?php echo json_encode($rankingChart['data']); ?>,
                    backgroundColor: <?php echo json_encode($rankingChart['colors']); ?>,
                    borderRadius: 8,
                    borderSkipped: false,
                }]
            },
            options: {
                responsive: true, maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: {
                    y: { beginAtZero: true, max: 1, grid: { color: '#C7D2FE' }, ticks: { color: '#6366F1' } },
                    x: { grid: { display: false }, ticks: { color: '#6366F1', maxRotation: 45 } }
                }
            }
        });
        <?php endif; ?>

        // Weight Chart (Doughnut)
        new Chart(document.getElementById('weightChart'), {
            type: 'doughnut',
            data: {
                labels: <?php echo json_encode($weightChart['labels']); ?>,
                datasets: [{
                    data: <?php echo json_encode($weightChart['data']); ?>,
                    backgroundColor: <?php echo json_encode($weightChart['colors']); ?>,
                    borderWidth: 2, borderColor: '#fff',
                }]
            },
            options: {
                responsive: true, maintainAspectRatio: false,
                plugins: {
                    legend: { position: 'bottom', labels: { color: '#1E1B4B', padding: 12, font: { size: 12 } } },
                    tooltip: { callbacks: { label: (ctx) => `${ctx.label}: ${ctx.parsed}%` } }
                },
                cutout: '65%'
            }
        });
    </script>
    <?php $__env->stopPush(); ?>

 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54)): ?>
<?php $attributes = $__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54; ?>
<?php unset($__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal9ac128a9029c0e4701924bd2d73d7f54)): ?>
<?php $component = $__componentOriginal9ac128a9029c0e4701924bd2d73d7f54; ?>
<?php unset($__componentOriginal9ac128a9029c0e4701924bd2d73d7f54); ?>
<?php endif; ?>
<?php /**PATH C:\SEMESTER 4\SPK\SPK Smartphone\resources\views/admin/dashboard.blade.php ENDPATH**/ ?>