<x-app-layout>
    <x-slot name="title">Detail Smartphone</x-slot>

    <div class="page-header">
        <div class="flex items-center gap-3">
            <a href="{{ route('smartphone.index') }}" class="btn-icon bg-tech-light hover:bg-tech-primary hover:text-white">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5L8.25 12l7.5-7.5" />
                </svg>
            </a>
            <div>
                <h1 class="page-title">{{ $smartphone->name }}</h1>
                <p class="page-subtitle">{{ $smartphone->brand }} &middot; {{ $smartphone->release_year ?? '-' }}</p>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Info Card -->
        <div class="lg:col-span-1 space-y-4">
            <div class="card text-center">
                <div class="w-20 h-20 bg-tech-light rounded-2xl flex items-center justify-center mx-auto mb-4">
                    <svg class="w-10 h-10 text-tech-primary" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 1.5H8.25A2.25 2.25 0 006 3.75v16.5a2.25 2.25 0 002.25 2.25h7.5A2.25 2.25 0 0018 20.25V3.75a2.25 2.25 0 00-2.25-2.25H13.5m-3 0V3h3V1.5m-3 0h3m-3 15.75h3" />
                    </svg>
                </div>
                <h2 class="text-lg font-bold text-tech-dark">{{ $smartphone->name }}</h2>
                <p class="text-tech-muted text-sm">{{ $smartphone->brand }}</p>
                <div class="mt-3 flex justify-center gap-2 flex-wrap">
                    @if($smartphone->status === 'active')
                        <span class="badge-success">Aktif</span>
                    @else
                        <span class="badge-warning">Nonaktif</span>
                    @endif
                    @if($smartphone->release_year)
                        <span class="badge-tech">{{ $smartphone->release_year }}</span>
                    @endif
                </div>
            </div>

            @if($smartphone->sawResult)
            <div class="card bg-tech-gradient text-white border-0">
                <p class="text-indigo-200 text-xs font-semibold uppercase tracking-wider mb-2">Hasil SAW</p>
                <p class="text-3xl font-bold">{{ number_format($smartphone->sawResult->final_score, 6) }}</p>
                <p class="text-indigo-200 text-sm mt-1">Rank #{{ $smartphone->sawResult->rank }}</p>
            </div>
            @endif

            <div class="card space-y-3">
                @if($smartphone->shopee_url)
                <a href="{{ $smartphone->shopee_url }}" target="_blank" class="flex items-center gap-2 text-sm text-orange-600 hover:underline font-medium">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 6H5.25A2.25 2.25 0 003 8.25v10.5A2.25 2.25 0 005.25 21h10.5A2.25 2.25 0 0018 18.75V10.5m-10.5 6L21 3m0 0h-5.25M21 3v5.25" />
                    </svg>
                    Beli di Shopee
                </a>
                @endif
                @if($smartphone->tokopedia_url)
                <a href="{{ $smartphone->tokopedia_url }}" target="_blank" class="flex items-center gap-2 text-sm text-green-600 hover:underline font-medium">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 6H5.25A2.25 2.25 0 003 8.25v10.5A2.25 2.25 0 005.25 21h10.5A2.25 2.25 0 0018 18.75V10.5m-10.5 6L21 3m0 0h-5.25M21 3v5.25" />
                    </svg>
                    Beli di Tokopedia
                </a>
                @endif
            </div>

            <div class="flex gap-2">
                <a href="{{ route('smartphone.edit', $smartphone) }}" class="btn-secondary flex-1 justify-center">Edit</a>
            </div>
        </div>

        <!-- Scores & Description -->
        <div class="lg:col-span-2 space-y-6">
            @if($smartphone->description)
            <div class="card">
                <h3 class="text-sm font-semibold text-tech-dark mb-2">Deskripsi</h3>
                <p class="text-sm text-tech-muted">{{ $smartphone->description }}</p>
            </div>
            @endif

            <!-- Nilai per Kriteria -->
            <div class="card">
                <h3 class="text-sm font-semibold text-tech-dark mb-4">Nilai Kriteria SAW</h3>
                @if($smartphone->scores->count() > 0)
                <div class="space-y-3">
                    @foreach($smartphone->scores->sortBy(fn($s) => $s->criteria?->weight_order) as $score)
                    <div class="flex items-center justify-between p-3 bg-tech-light rounded-xl">
                        <div>
                            <p class="text-sm font-medium text-tech-dark">{{ $score->criteria?->name ?? 'Kriteria' }}</p>
                            <span class="text-xs {{ $score->criteria?->type === 'benefit' ? 'text-green-600' : 'text-red-500' }}">
                                {{ $score->criteria?->type === 'benefit' ? 'Benefit' : 'Cost' }} &middot; Bobot: {{ number_format(($score->criteria?->weight ?? 0) * 100, 0) }}%
                            </span>
                        </div>
                        <div class="text-right">
                            <p class="text-lg font-bold text-tech-primary">
                                {{ number_format($score->score, 0, ',', '.') }}
                            </p>
                            @php
                                $unit = match($score->criteria?->code) {
                                    'C1' => 'Rp',
                                    'C2' => 'GB',
                                    'C3' => 'mAh',
                                    'C4' => 'MP',
                                    default => ''
                                };
                            @endphp
                            <p class="text-xs text-tech-muted">{{ $unit }}</p>
                        </div>
                    </div>
                    @endforeach
                </div>
                @else
                <div class="text-center py-6 text-tech-muted">
                    <p class="text-sm">Belum ada nilai untuk smartphone ini.</p>
                    <a href="{{ route('smartphone.edit', $smartphone) }}" class="btn-primary mt-3 inline-flex">Input Nilai Kriteria</a>
                </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
