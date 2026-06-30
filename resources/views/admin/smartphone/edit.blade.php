<x-app-layout>
    <x-slot name="title">Edit Smartphone</x-slot>

    <div class="page-header">
        <div class="flex items-center gap-3">
            <a href="{{ route('smartphone.index') }}" class="btn-icon bg-tech-light hover:bg-tech-primary hover:text-white">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5L8.25 12l7.5-7.5" />
                </svg>
            </a>
            <div>
                <h1 class="page-title">Edit Smartphone</h1>
                <p class="page-subtitle">{{ $smartphone->name }}</p>
            </div>
        </div>
    </div>

    <div class="max-w-2xl">
        <form method="POST" action="{{ route('smartphone.update', $smartphone) }}" enctype="multipart/form-data" class="space-y-6">
            @csrf @method('PUT')

            {{-- ===== SECTION 1: Info Smartphone ===== --}}
            <div class="card">
                <h2 class="text-sm font-semibold text-tech-dark uppercase tracking-wide mb-4 flex items-center gap-2">
                    <span class="w-5 h-5 rounded-full bg-tech-primary text-white flex items-center justify-center text-xs font-bold">1</span>
                    Informasi Smartphone
                </h2>

                <div class="space-y-5">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="form-label">Nama Smartphone <span class="text-red-500">*</span></label>
                            <input type="text" name="name" value="{{ old('name', $smartphone->name) }}" class="form-input" required>
                            @error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="form-label">Merek <span class="text-red-500">*</span></label>
                            <input type="text" name="brand" value="{{ old('brand', $smartphone->brand) }}" class="form-input" required>
                            @error('brand') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="form-label">Tahun Rilis</label>
                            <input type="text" name="release_year" value="{{ old('release_year', $smartphone->release_year) }}" class="form-input">
                        </div>
                        <div>
                            <label class="form-label">Status <span class="text-red-500">*</span></label>
                            <select name="status" class="form-select">
                                <option value="active" {{ old('status', $smartphone->status) === 'active' ? 'selected' : '' }}>Aktif</option>
                                <option value="inactive" {{ old('status', $smartphone->status) === 'inactive' ? 'selected' : '' }}>Nonaktif</option>
                            </select>
                        </div>
                    </div>

                    <div>
                        <label class="form-label">Deskripsi</label>
                        <textarea name="description" rows="3" class="form-input resize-none">{{ old('description', $smartphone->description) }}</textarea>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="form-label">Link Shopee</label>
                            <input type="url" name="shopee_url" value="{{ old('shopee_url', $smartphone->shopee_url) }}" class="form-input">
                        </div>
                        <div>
                            <label class="form-label">Link Tokopedia</label>
                            <input type="url" name="tokopedia_url" value="{{ old('tokopedia_url', $smartphone->tokopedia_url) }}" class="form-input">
                        </div>
                    </div>

                    <div>
                        <label class="form-label">Ganti Foto (opsional)</label>
                        @if($smartphone->image)
                            <div class="mb-2">
                                <img src="{{ asset('storage/' . $smartphone->image) }}"
                                     alt="{{ $smartphone->name }}"
                                     class="w-24 h-24 object-cover rounded-xl border border-tech-light">
                                <p class="text-xs text-tech-muted mt-1">Foto saat ini</p>
                            </div>
                        @endif
                        <input type="file" name="image" accept="image/*" class="form-input">
                    </div>
                </div>
            </div>

            {{-- ===== SECTION 2: Nilai Kriteria SAW ===== --}}
            <div class="card">
                <h2 class="text-sm font-semibold text-tech-dark uppercase tracking-wide mb-1 flex items-center gap-2">
                    <span class="w-5 h-5 rounded-full bg-violet-600 text-white flex items-center justify-center text-xs font-bold">2</span>
                    Nilai Kriteria SAW
                </h2>
                <p class="text-xs text-tech-muted mb-4">Nilai aktual tiap kriteria untuk perhitungan metode SAW.</p>

                @if($criterias->isEmpty())
                    <div class="p-4 bg-amber-50 border border-amber-200 rounded-xl text-sm text-amber-700">
                        ⚠ Belum ada kriteria aktif. <a href="{{ route('kriteria.create') }}" class="font-semibold underline">Tambah kriteria</a> terlebih dahulu.
                    </div>
                @else
                    {{-- Status kelengkapan --}}
                    @php
                        $filledCount = count(array_filter($scoreLookup, fn($v) => $v !== null && $v !== ''));
                        $totalCount  = $criterias->count();
                        $isComplete  = $filledCount >= $totalCount;
                    @endphp
                    <div class="flex items-center gap-3 mb-4 p-3 rounded-xl {{ $isComplete ? 'bg-green-50 border border-green-200' : 'bg-amber-50 border border-amber-200' }}">
                        @if($isComplete)
                            <svg class="w-5 h-5 text-green-600 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            <p class="text-sm text-green-700 font-medium">Semua nilai kriteria sudah terisi ({{ $filledCount }}/{{ $totalCount }})</p>
                        @else
                            <svg class="w-5 h-5 text-amber-600 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126z" />
                            </svg>
                            <p class="text-sm text-amber-700 font-medium">{{ $filledCount }}/{{ $totalCount }} nilai terisi. Lengkapi agar bisa dihitung SAW.</p>
                        @endif
                    </div>

                    {{-- Info bobot --}}
                    <div class="flex flex-wrap gap-2 mb-4">
                        @foreach($criterias as $c)
                        <span class="badge {{ $c->type === 'benefit' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                            {{ $c->code }}: {{ $c->name }} {{ number_format($c->weight * 100, 0) }}%
                        </span>
                        @endforeach
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        @php
                            $hints = [
                                'C1' => 'Harga dalam Rupiah, contoh: 3499000',
                                'C2' => 'RAM dalam GB, contoh: 8',
                                'C3' => 'Kapasitas baterai mAh, contoh: 5000',
                                'C4' => 'Resolusi kamera MP, contoh: 108',
                            ];
                            $units = ['C1' => 'Rp', 'C2' => 'GB', 'C3' => 'mAh', 'C4' => 'MP'];
                        @endphp
                        @foreach($criterias as $c)
                        <div>
                            <label class="form-label flex items-center gap-1.5">
                                <span class="font-mono text-xs text-tech-primary bg-tech-light px-1.5 py-0.5 rounded">{{ $c->code }}</span>
                                {{ $c->name }}
                                <span class="text-xs {{ $c->type === 'benefit' ? 'text-green-600' : 'text-red-500' }} font-normal">({{ $c->type }})</span>
                                @if(isset($units[$c->code]))
                                <span class="text-xs text-tech-muted font-normal">[{{ $units[$c->code] }}]</span>
                                @endif
                            </label>
                            <input type="number" name="scores[{{ $c->id }}]"
                                   value="{{ old('scores.' . $c->id, $scoreLookup[$c->id] ?? '') }}"
                                   step="any" min="0"
                                   placeholder="{{ $hints[$c->code] ?? 'Masukkan nilai...' }}"
                                   class="form-input {{ isset($scoreLookup[$c->id]) ? 'border-green-300 bg-green-50/30' : '' }}">
                            @error("scores.{$c->id}") <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                        @endforeach
                    </div>
                    <p class="text-xs text-tech-muted mt-3">
                        💡 Nilai yang sudah ada ditampilkan otomatis. Ubah jika perlu, lalu simpan.
                    </p>
                @endif
            </div>

            {{-- Tombol Aksi --}}
            <div class="flex gap-3">
                <button type="submit" class="btn-primary">Simpan Perubahan</button>
                <a href="{{ route('smartphone.index') }}" class="btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</x-app-layout>
