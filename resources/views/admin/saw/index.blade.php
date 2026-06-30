<x-app-layout>
    <x-slot name="title">Input Penilaian SAW</x-slot>

    <!-- Header -->
    <div class="page-header flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="page-title">Input Penilaian SAW</h1>
            <p class="page-subtitle">Masukkan nilai aktual tiap kriteria untuk setiap smartphone</p>
        </div>
        <div class="flex gap-2">
            <form method="POST" action="{{ route('saw.calculate') }}">
                @csrf
                <button type="submit" class="btn-primary"
                    onclick="return confirm('Jalankan perhitungan SAW untuk semua smartphone yang sudah dinilai?')">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.59 14.37a6 6 0 01-5.84 7.38v-4.8m5.84-2.58a14.98 14.98 0 006.16-12.12A14.98 14.98 0 009.631 8.41m5.96 5.96a14.926 14.926 0 01-5.841 2.58m-.119-8.54a6 6 0 00-7.381 5.84h4.8m2.581-5.84a14.927 14.927 0 00-2.58 5.84m2.699 2.7c-.103.021-.207.041-.311.06a15.09 15.09 0 01-2.448-2.448 14.9 14.9 0 01.06-.312m-2.24 2.39a4.493 4.493 0 00-1.757 4.306 4.493 4.493 0 004.306-1.758M16.5 9a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0z" />
                    </svg>
                    Hitung SAW
                </button>
            </form>
            <a href="{{ route('saw.results') }}" class="btn-secondary">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 18.75h-9m9 0a3 3 0 013 3h-15a3 3 0 013-3m9 0v-3.375c0-.621-.503-1.125-1.125-1.125h-.871" />
                </svg>
                Lihat Ranking
            </a>
        </div>
    </div>

    <!-- Stats Info -->
    <div class="grid grid-cols-3 gap-4 mb-6">
        <div class="card text-center">
            <p class="text-2xl font-bold text-tech-primary">{{ $totalPhones }}</p>
            <p class="text-xs text-tech-muted mt-1">Total Smartphone</p>
        </div>
        <div class="card text-center">
            <p class="text-2xl font-bold text-green-600">{{ $completedPhones }}</p>
            <p class="text-xs text-tech-muted mt-1">Sudah Lengkap</p>
        </div>
        <div class="card text-center">
            <p class="text-2xl font-bold text-violet-600">{{ $totalCriteria }}</p>
            <p class="text-xs text-tech-muted mt-1">Kriteria Aktif</p>
        </div>
    </div>

    <!-- Info Bobot -->
    <div class="card mb-6 bg-tech-light border-tech-border">
        <div class="flex flex-wrap items-center gap-3">
            <span class="text-sm font-semibold text-tech-dark">Bobot Kriteria:</span>
            @foreach($criteria as $c)
            <span class="badge {{ $c->type === 'benefit' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                {{ $c->name }} {{ number_format($c->weight * 100, 0) }}% ({{ $c->type }})
            </span>
            @endforeach
        </div>
        <p class="text-xs text-tech-muted mt-2">
            Masukkan nilai aktual: Harga (Rupiah), RAM (GB), Baterai (mAh), Kamera (MP)
        </p>
    </div>

    <!-- Daftar Smartphone + Form Penilaian -->
    <div class="space-y-4">
        @forelse($smartphones as $phone)
        @php
            $comp = $completeness[$phone->id] ?? ['filled' => 0, 'total' => 0, 'percent' => 0, 'complete' => false];
            $scoreLookup = $phone->scores->pluck('score', 'criteria_id')->toArray();
        @endphp

        <div class="card" x-data="{ open: false }">
            <!-- Header accordion -->
            <div class="flex items-center justify-between cursor-pointer" @click="open = !open">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl {{ $comp['complete'] ? 'bg-green-100' : 'bg-tech-light' }} flex items-center justify-center flex-shrink-0">
                        @if($comp['complete'])
                        <svg class="w-5 h-5 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        @else
                        <svg class="w-5 h-5 text-tech-muted" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 1.5H8.25A2.25 2.25 0 006 3.75v16.5a2.25 2.25 0 002.25 2.25h7.5A2.25 2.25 0 0018 20.25V3.75a2.25 2.25 0 00-2.25-2.25H13.5m-3 0V3h3V1.5m-3 0h3" />
                        </svg>
                        @endif
                    </div>
                    <div>
                        <p class="font-semibold text-tech-dark text-sm">{{ $phone->name }}</p>
                        <p class="text-xs text-tech-muted">{{ $phone->brand }} &bull; {{ $comp['filled'] }}/{{ $comp['total'] }} kriteria</p>
                    </div>
                </div>
                <div class="flex items-center gap-3">
                    <!-- Progress bar -->
                    <div class="hidden sm:block w-24 bg-tech-border rounded-full h-1.5">
                        <div class="h-1.5 rounded-full progress-bar {{ $comp['complete'] ? 'bg-green-500' : 'bg-tech-primary' }}"
                             style="width: 0%" data-width="{{ $comp['percent'] }}"></div>
                    </div>
                    <span class="text-xs font-medium {{ $comp['complete'] ? 'text-green-600' : 'text-tech-muted' }}">
                        {{ $comp['percent'] }}%
                    </span>
                    <svg class="w-4 h-4 text-tech-muted transition-transform duration-200" :class="open ? 'rotate-180' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5" />
                    </svg>
                </div>
            </div>

            <!-- Form Penilaian -->
            <div x-show="open" x-transition class="mt-4 pt-4 border-t border-tech-border" style="display:none">
                <form method="POST" action="{{ route('saw.score') }}">
                    @csrf
                    <input type="hidden" name="smartphone_id" value="{{ $phone->id }}">

                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-4">
                        @foreach($criteria as $c)
                        @php
                            $hints = [
                                'C1' => 'Harga dalam Rupiah, contoh: 3499000',
                                'C2' => 'RAM dalam GB, contoh: 8',
                                'C3' => 'Kapasitas baterai mAh, contoh: 5000',
                                'C4' => 'Resolusi kamera MP, contoh: 108',
                            ];
                            $units = ['C1' => 'Rp', 'C2' => 'GB', 'C3' => 'mAh', 'C4' => 'MP'];
                        @endphp
                        <div>
                            <label class="form-label flex items-center gap-1">
                                {{ $c->name }}
                                <span class="text-xs {{ $c->type === 'benefit' ? 'text-green-600' : 'text-red-500' }} font-normal">({{ $c->type }})</span>
                                <span class="text-xs text-tech-muted font-normal">{{ $units[$c->code] ?? '' }}</span>
                            </label>
                            <input type="number" name="scores[{{ $c->id }}]"
                                   value="{{ old("scores.{$c->id}", $scoreLookup[$c->id] ?? '') }}"
                                   step="any" min="0"
                                   placeholder="{{ $hints[$c->code] ?? '0' }}"
                                   class="form-input">
                            @error("scores.{$c->id}") <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                        @endforeach
                    </div>

                    <button type="submit" class="btn-primary">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        Simpan Penilaian
                    </button>
                </form>
            </div>
        </div>
        @empty
        <div class="card text-center py-10 text-tech-muted">
            <p class="text-sm">Belum ada smartphone aktif.</p>
            <a href="{{ route('smartphone.create') }}" class="btn-primary mt-3 inline-flex">Tambah Smartphone</a>
        </div>
        @endforelse
    </div>
</x-app-layout>
