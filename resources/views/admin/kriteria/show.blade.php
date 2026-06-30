<x-app-layout>
    <x-slot name="title">Detail Kriteria</x-slot>

    <div class="page-header">
        <div class="flex items-center gap-3">
            <a href="{{ route('kriteria.index') }}" class="btn-icon bg-tech-light hover:bg-tech-primary hover:text-white">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5L8.25 12l7.5-7.5" />
                </svg>
            </a>
            <div>
                <h1 class="page-title">Detail Kriteria</h1>
                <p class="page-subtitle">{{ $kriteria->code }} &mdash; {{ $kriteria->name }}</p>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Info Card -->
        <div class="lg:col-span-1 space-y-4">
            <div class="card text-center">
                <div class="w-20 h-20 bg-tech-light rounded-2xl flex items-center justify-center mx-auto mb-4">
                    <span class="text-2xl font-black text-tech-primary font-mono">{{ $kriteria->code }}</span>
                </div>
                <h2 class="text-lg font-bold text-tech-dark">{{ $kriteria->name }}</h2>
                <div class="mt-3 flex justify-center gap-2 flex-wrap">
                    @if($kriteria->type === 'benefit')
                        <span class="badge bg-green-100 text-green-700">Benefit</span>
                    @else
                        <span class="badge bg-red-100 text-red-700">Cost</span>
                    @endif
                    @if($kriteria->is_active)
                        <span class="badge-success">Aktif</span>
                    @else
                        <span class="badge-warning">Nonaktif</span>
                    @endif
                </div>
            </div>

            <div class="card bg-tech-gradient text-white border-0">
                <p class="text-indigo-200 text-xs font-semibold uppercase tracking-wider mb-2">Bobot Kriteria</p>
                <p class="text-4xl font-bold">{{ number_format($kriteria->weight * 100, 0) }}%</p>
                <p class="text-indigo-200 text-sm mt-1">Urutan ke-{{ $kriteria->weight_order }}</p>
            </div>

            <div class="flex gap-2">
                <a href="{{ route('kriteria.edit', $kriteria) }}" class="btn-primary flex-1 justify-center">Edit Kriteria</a>
            </div>
        </div>

        <!-- Detail & Statistik -->
        <div class="lg:col-span-2 space-y-6">
            @if($kriteria->description)
            <div class="card">
                <h3 class="text-sm font-semibold text-tech-dark mb-2">Deskripsi</h3>
                <p class="text-sm text-tech-muted">{{ $kriteria->description }}</p>
            </div>
            @endif

            <!-- Info Detail -->
            <div class="card">
                <h3 class="text-sm font-semibold text-tech-dark mb-4">Informasi Kriteria</h3>
                <dl class="space-y-3">
                    <div class="flex items-center justify-between py-2 border-b border-tech-border">
                        <dt class="text-sm text-tech-muted">Kode</dt>
                        <dd class="text-sm font-bold text-tech-primary font-mono">{{ $kriteria->code }}</dd>
                    </div>
                    <div class="flex items-center justify-between py-2 border-b border-tech-border">
                        <dt class="text-sm text-tech-muted">Nama</dt>
                        <dd class="text-sm font-medium text-tech-dark">{{ $kriteria->name }}</dd>
                    </div>
                    <div class="flex items-center justify-between py-2 border-b border-tech-border">
                        <dt class="text-sm text-tech-muted">Tipe</dt>
                        <dd>
                            @if($kriteria->type === 'benefit')
                                <span class="badge bg-green-100 text-green-700">Benefit (Semakin besar semakin baik)</span>
                            @else
                                <span class="badge bg-red-100 text-red-700">Cost (Semakin kecil semakin baik)</span>
                            @endif
                        </dd>
                    </div>
                    <div class="flex items-center justify-between py-2 border-b border-tech-border">
                        <dt class="text-sm text-tech-muted">Bobot</dt>
                        <dd class="flex items-center gap-2">
                            <div class="w-24 bg-tech-border rounded-full h-2">
                                <div class="h-2 rounded-full bg-tech-primary"
                                     style="width: {{ number_format($kriteria->weight * 100, 0) }}%"></div>
                            </div>
                            <span class="text-sm font-semibold text-tech-dark">{{ number_format($kriteria->weight * 100, 0) }}%</span>
                        </dd>
                    </div>
                    <div class="flex items-center justify-between py-2 border-b border-tech-border">
                        <dt class="text-sm text-tech-muted">Urutan</dt>
                        <dd class="text-sm font-medium text-tech-dark">{{ $kriteria->weight_order }}</dd>
                    </div>
                    <div class="flex items-center justify-between py-2 border-b border-tech-border">
                        <dt class="text-sm text-tech-muted">Status</dt>
                        <dd>
                            @if($kriteria->is_active)
                                <span class="badge-success">Aktif</span>
                            @else
                                <span class="badge-warning">Nonaktif</span>
                            @endif
                        </dd>
                    </div>
                    <div class="flex items-center justify-between py-2">
                        <dt class="text-sm text-tech-muted">Data Nilai</dt>
                        <dd class="text-sm font-semibold {{ $kriteria->smartphone_scores_count > 0 ? 'text-green-600' : 'text-tech-muted' }}">
                            {{ $kriteria->smartphone_scores_count }} smartphone
                        </dd>
                    </div>
                </dl>
            </div>

            <!-- Panduan Penilaian -->
            <div class="card">
                <h3 class="text-sm font-semibold text-tech-dark mb-3">Panduan Penilaian</h3>
                @if($kriteria->code === 'C1')
                <div class="space-y-2 text-sm text-tech-muted">
                    <p>Kriteria <strong class="text-tech-dark">Harga</strong> bersifat <span class="text-red-600 font-medium">Cost</span> — semakin murah harga smartphone, semakin tinggi nilainya dalam SAW.</p>
                    <p>Satuan: <strong class="text-tech-dark">Rupiah (Rp)</strong></p>
                </div>
                @elseif($kriteria->code === 'C2')
                <div class="space-y-2 text-sm text-tech-muted">
                    <p>Kriteria <strong class="text-tech-dark">RAM</strong> bersifat <span class="text-green-600 font-medium">Benefit</span> — semakin besar RAM smartphone, semakin tinggi nilainya dalam SAW.</p>
                    <p>Satuan: <strong class="text-tech-dark">GB (Gigabyte)</strong></p>
                </div>
                @elseif($kriteria->code === 'C3')
                <div class="space-y-2 text-sm text-tech-muted">
                    <p>Kriteria <strong class="text-tech-dark">Kapasitas Baterai</strong> bersifat <span class="text-green-600 font-medium">Benefit</span> — semakin besar kapasitas baterai, semakin tinggi nilainya dalam SAW.</p>
                    <p>Satuan: <strong class="text-tech-dark">mAh (miliampere-hour)</strong></p>
                </div>
                @elseif($kriteria->code === 'C4')
                <div class="space-y-2 text-sm text-tech-muted">
                    <p>Kriteria <strong class="text-tech-dark">Resolusi Kamera</strong> bersifat <span class="text-green-600 font-medium">Benefit</span> — semakin tinggi resolusi kamera, semakin tinggi nilainya dalam SAW.</p>
                    <p>Satuan: <strong class="text-tech-dark">MP (Megapixel)</strong></p>
                </div>
                @else
                <p class="text-sm text-tech-muted">
                    @if($kriteria->type === 'benefit')
                        Kriteria ini bersifat <span class="text-green-600 font-medium">Benefit</span> — nilai yang lebih besar lebih diutamakan.
                    @else
                        Kriteria ini bersifat <span class="text-red-600 font-medium">Cost</span> — nilai yang lebih kecil lebih diutamakan.
                    @endif
                </p>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
