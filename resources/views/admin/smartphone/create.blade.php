<x-app-layout>
    <x-slot name="title">Tambah Smartphone</x-slot>

    <div class="page-header">
        <div class="flex items-center gap-3">
            <a href="{{ route('smartphone.index') }}" class="btn-icon bg-tech-light hover:bg-tech-primary hover:text-white">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5L8.25 12l7.5-7.5" />
                </svg>
            </a>
            <div>
                <h1 class="page-title">Tambah Smartphone</h1>
                <p class="page-subtitle">Tambahkan smartphone baru beserta nilai kriteria SAW</p>
            </div>
        </div>
    </div>

    <div class="max-w-2xl">
        <form method="POST" action="{{ route('smartphone.store') }}" enctype="multipart/form-data" class="space-y-6">
            @csrf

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
                            <input type="text" name="name" value="{{ old('name') }}" class="form-input" placeholder="e.g. Samsung Galaxy A55" required>
                            @error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="form-label">Merek <span class="text-red-500">*</span></label>
                            <input type="text" name="brand" value="{{ old('brand') }}" class="form-input" placeholder="e.g. Samsung, Xiaomi" required>
                            @error('brand') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="form-label">Tahun Rilis</label>
                            <input type="text" name="release_year" value="{{ old('release_year') }}" class="form-input" placeholder="e.g. 2024">
                            @error('release_year') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="form-label">Status <span class="text-red-500">*</span></label>
                            <select name="status" class="form-select">
                                <option value="active" {{ old('status') !== 'inactive' ? 'selected' : '' }}>Aktif</option>
                                <option value="inactive" {{ old('status') === 'inactive' ? 'selected' : '' }}>Nonaktif</option>
                            </select>
                            @error('status') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div>
                        <label class="form-label">Deskripsi</label>
                        <textarea name="description" rows="3" class="form-input resize-none" placeholder="Deskripsi singkat smartphone...">{{ old('description') }}</textarea>
                        @error('description') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="form-label">Link Shopee</label>
                            <input type="url" name="shopee_url" value="{{ old('shopee_url') }}" class="form-input" placeholder="https://shopee.co.id/...">
                            @error('shopee_url') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="form-label">Link Tokopedia</label>
                            <input type="url" name="tokopedia_url" value="{{ old('tokopedia_url') }}" class="form-input" placeholder="https://www.tokopedia.com/...">
                            @error('tokopedia_url') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div>
                        <label class="form-label">Foto (opsional)</label>
                        <input type="file" name="image" accept="image/*" class="form-input">
                        @error('image') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                </div>
            </div>

            {{-- ===== SECTION 2: Nilai Kriteria SAW ===== --}}
            <div class="card">
                <h2 class="text-sm font-semibold text-tech-dark uppercase tracking-wide mb-1 flex items-center gap-2">
                    <span class="w-5 h-5 rounded-full bg-violet-600 text-white flex items-center justify-center text-xs font-bold">2</span>
                    Nilai Kriteria SAW
                </h2>
                <p class="text-xs text-tech-muted mb-4">Isi nilai aktual untuk setiap kriteria. Nilai ini digunakan untuk perhitungan SAW.</p>

                @if($criterias->isEmpty())
                    <div class="p-4 bg-amber-50 border border-amber-200 rounded-xl text-sm text-amber-700">
                        ⚠ Belum ada kriteria aktif. <a href="{{ route('kriteria.create') }}" class="font-semibold underline">Tambah kriteria</a> terlebih dahulu.
                    </div>
                @else
                    {{-- Info bobot --}}
                    <div class="flex flex-wrap gap-2 mb-4">
                        @foreach($criterias as $c)
                        <span class="badge {{ $c->type === 'benefit' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                            {{ $c->code }}: {{ $c->name }} {{ number_format($c->weight * 100, 0) }}% ({{ $c->type }})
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
                                   value="{{ old('scores.' . $c->id) }}"
                                   step="any" min="0"
                                   placeholder="{{ $hints[$c->code] ?? 'Masukkan nilai...' }}"
                                   class="form-input">
                            @error("scores.{$c->id}") <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                        @endforeach
                    </div>
                    <p class="text-xs text-tech-muted mt-3">
                        💡 Nilai kriteria bisa dikosongkan dan diisi nanti, namun smartphone tidak akan dihitung SAW sebelum semua nilai terisi.
                    </p>
                @endif
            </div>

            {{-- Tombol Aksi --}}
            <div class="flex gap-3">
                <button type="submit" class="btn-primary">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                    </svg>
                    Simpan Smartphone
                </button>
                <a href="{{ route('smartphone.index') }}" class="btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</x-app-layout>
