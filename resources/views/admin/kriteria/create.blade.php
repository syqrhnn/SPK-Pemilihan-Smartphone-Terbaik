<x-app-layout>
    <x-slot name="title">Tambah Kriteria</x-slot>

    <div class="page-header">
        <div class="flex items-center gap-3">
            <a href="{{ route('kriteria.index') }}" class="btn-icon bg-tech-light hover:bg-tech-primary hover:text-white">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5L8.25 12l7.5-7.5" />
                </svg>
            </a>
            <div>
                <h1 class="page-title">Tambah Kriteria</h1>
                <p class="page-subtitle">Tambahkan kriteria baru ke sistem SAW</p>
            </div>
        </div>
    </div>

    <div class="max-w-xl">
        <div class="card">
            {{-- Info Bobot Tersisa --}}
            @php
                $sisaBobot = round((1.0 - $existingTotal) * 100, 1);
                $existingPersen = round($existingTotal * 100, 1);
            @endphp
            <div class="mb-5 p-3 rounded-xl border {{ abs($existingTotal - 1.0) < 0.001 ? 'bg-red-50 border-red-200' : 'bg-indigo-50 border-indigo-200' }}">
                <div class="flex items-center justify-between">
                    <span class="text-sm font-semibold {{ abs($existingTotal - 1.0) < 0.001 ? 'text-red-700' : 'text-indigo-700' }}">
                        Total bobot terkini: <span id="totalDisplay">{{ $existingPersen }}%</span>
                    </span>
                    <span class="text-sm font-semibold {{ $sisaBobot <= 0 ? 'text-red-600' : 'text-green-700' }}">
                        Sisa: <span id="sisaDisplay">{{ $sisaBobot }}%</span>
                    </span>
                </div>
                <div class="mt-2 w-full bg-white rounded-full h-2">
                    <div id="bobotBar" class="h-2 rounded-full transition-all duration-300 {{ abs($existingTotal - 1.0) < 0.001 ? 'bg-red-500' : 'bg-indigo-500' }}"
                         style="width: {{ min($existingPersen, 100) }}%"></div>
                </div>
                @if(abs($existingTotal - 1.0) < 0.001)
                <p class="text-xs text-red-600 mt-1 font-medium">⚠ Total bobot sudah 100%. Tidak dapat menambah kriteria baru.</p>
                @else
                <p class="text-xs text-indigo-600 mt-1">Sisa bobot yang bisa digunakan: <strong>{{ $sisaBobot }}%</strong></p>
                @endif
            </div>

            <form method="POST" action="{{ route('kriteria.store') }}" class="space-y-5">
                @csrf

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="form-label">Kode <span class="text-red-500">*</span></label>
                        <input type="text" name="code" value="{{ old('code', $nextCode) }}"
                               class="form-input font-mono" placeholder="C1" required>
                        @error('code') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="form-label">Urutan Tampil <span class="text-red-500">*</span></label>
                        <input type="number" name="weight_order" value="{{ old('weight_order', $nextOrder) }}"
                               class="form-input" min="0" required>
                        @error('weight_order') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div>
                    <label class="form-label">Nama Kriteria <span class="text-red-500">*</span></label>
                    <input type="text" name="name" value="{{ old('name') }}"
                           class="form-input" placeholder="e.g. Harga, RAM, Baterai" required>
                    @error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="form-label">Tipe <span class="text-red-500">*</span></label>
                        <select name="type" class="form-select">
                            <option value="benefit" {{ old('type') === 'benefit' ? 'selected' : '' }}>Benefit (semakin besar semakin baik)</option>
                            <option value="cost" {{ old('type') === 'cost' ? 'selected' : '' }}>Cost (semakin kecil semakin baik)</option>
                        </select>
                        @error('type') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="form-label">Bobot (%) <span class="text-red-500">*</span></label>
                        <div class="relative">
                            <input type="number" id="weightPersen" value="{{ old('weight_persen', $sisaBobot) }}"
                                   class="form-input pr-8" step="0.1" min="0" max="{{ $sisaBobot }}"
                                   placeholder="{{ $sisaBobot }}" oninput="syncBobot()">
                            <span class="absolute right-3 top-1/2 -translate-y-1/2 text-tech-muted text-sm font-semibold">%</span>
                        </div>
                        {{-- Hidden field untuk backend (nilai 0–1) --}}
                        <input type="hidden" name="weight" id="weightDecimal" value="{{ old('weight', round($existingTotal == 1.0 ? 0 : (1 - $existingTotal), 4)) }}">
                        <p class="text-xs text-tech-muted mt-1" id="weightHint">
                            Maks: <strong>{{ $sisaBobot }}%</strong> &bull; Nilai desimal: <span id="decimalPreview">{{ round($existingTotal == 1.0 ? 0 : (1 - $existingTotal), 4) }}</span>
                        </p>
                        @error('weight') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div>
                    <label class="form-label">Deskripsi</label>
                    <textarea name="description" rows="3" class="form-input resize-none"
                              placeholder="Penjelasan kriteria...">{{ old('description') }}</textarea>
                    @error('description') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div class="flex items-center gap-2">
                    <input type="checkbox" name="is_active" id="is_active" value="1"
                           {{ old('is_active', '1') == '1' ? 'checked' : '' }}
                           class="w-4 h-4 rounded text-tech-primary focus:ring-tech-primary">
                    <label for="is_active" class="text-sm text-tech-dark font-medium">Aktifkan kriteria ini</label>
                </div>

                <div class="flex gap-3 pt-2">
                    <button type="submit" class="btn-primary" {{ $sisaBobot <= 0 ? 'disabled' : '' }}>Simpan Kriteria</button>
                    <a href="{{ route('kriteria.index') }}" class="btn-secondary">Batal</a>
                </div>
            </form>
        </div>
    </div>

    @push('scripts')
    <script>
        const existingPersen = {{ $existingPersen }};
        const maxBobot = {{ $sisaBobot }};

        function syncBobot() {
            const persen = parseFloat(document.getElementById('weightPersen').value) || 0;
            const decimal = Math.round((persen / 100) * 10000) / 10000;
            const total = Math.round((existingPersen + persen) * 10) / 10;

            document.getElementById('weightDecimal').value = decimal;
            document.getElementById('decimalPreview').textContent = decimal.toFixed(4);

            // Update total bar
            document.getElementById('totalDisplay').textContent = total.toFixed(1) + '%';
            document.getElementById('sisaDisplay').textContent = Math.round((maxBobot - persen) * 10) / 10 + '%';
            document.getElementById('bobotBar').style.width = Math.min(total, 100) + '%';
        }

        // Init on page load
        syncBobot();
    </script>
    @endpush
</x-app-layout>
