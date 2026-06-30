<x-app-layout>
    <x-slot name="title">Edit Kriteria</x-slot>

    <div class="page-header">
        <div class="flex items-center gap-3">
            <a href="{{ route('kriteria.index') }}" class="btn-icon bg-tech-light hover:bg-tech-primary hover:text-white">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5L8.25 12l7.5-7.5" />
                </svg>
            </a>
            <div>
                <h1 class="page-title">Edit Kriteria</h1>
                <p class="page-subtitle">{{ $kriteria->code }} – {{ $kriteria->name }}</p>
            </div>
        </div>
    </div>

    <div class="max-w-xl">
        <div class="card">
            {{-- Info Bobot: existingTotal = total kriteria LAIN (tidak termasuk kriteria ini) --}}
            @php
                $existingPersen    = round($existingTotal * 100, 1);      // bobot kriteria lain (%)
                $currentPersen     = round($kriteria->weight * 100, 1);   // bobot kriteria ini saat ini (%)
                $maxBobot          = round((1.0 - $existingTotal) * 100, 1); // maksimal yang boleh untuk kriteria ini
                $totalSaatIni      = round(($existingTotal + $kriteria->weight) * 100, 1);
            @endphp
            <div class="mb-5 p-3 rounded-xl border bg-indigo-50 border-indigo-200">
                <div class="flex items-center justify-between">
                    <span class="text-sm font-semibold text-indigo-700">
                        Total bobot terkini: <span id="totalDisplay">{{ $totalSaatIni }}%</span>
                    </span>
                    <span class="text-sm font-semibold text-green-700">
                        Maks bobot kriteria ini: <strong>{{ $maxBobot }}%</strong>
                    </span>
                </div>
                <div class="mt-2 w-full bg-white rounded-full h-2">
                    <div id="bobotBar" class="h-2 rounded-full transition-all duration-300 bg-indigo-500"
                         style="width: {{ min($totalSaatIni, 100) }}%"></div>
                </div>
                <p class="text-xs text-indigo-600 mt-1">
                    Bobot kriteria lain: <strong>{{ $existingPersen }}%</strong> &bull;
                    Bobot saat ini: <strong>{{ $currentPersen }}%</strong>
                </p>
            </div>

            <form method="POST" action="{{ route('kriteria.update', $kriteria) }}" class="space-y-5">
                @csrf @method('PUT')

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="form-label">Kode <span class="text-red-500">*</span></label>
                        <input type="text" name="code" value="{{ old('code', $kriteria->code) }}"
                               class="form-input font-mono" required>
                        @error('code') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="form-label">Urutan Tampil <span class="text-red-500">*</span></label>
                        <input type="number" name="weight_order" value="{{ old('weight_order', $kriteria->weight_order) }}"
                               class="form-input" min="0" required>
                        @error('weight_order') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div>
                    <label class="form-label">Nama Kriteria <span class="text-red-500">*</span></label>
                    <input type="text" name="name" value="{{ old('name', $kriteria->name) }}"
                           class="form-input" required>
                    @error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="form-label">Tipe <span class="text-red-500">*</span></label>
                        <select name="type" class="form-select">
                            <option value="benefit" {{ old('type', $kriteria->type) === 'benefit' ? 'selected' : '' }}>Benefit</option>
                            <option value="cost" {{ old('type', $kriteria->type) === 'cost' ? 'selected' : '' }}>Cost</option>
                        </select>
                        @error('type') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="form-label">Bobot (%) <span class="text-red-500">*</span></label>
                        <div class="relative">
                            <input type="number" id="weightPersen"
                                   value="{{ old('weight_persen', $currentPersen) }}"
                                   class="form-input pr-8" step="0.1" min="0" max="{{ $maxBobot }}"
                                   placeholder="{{ $currentPersen }}" oninput="syncBobot()">
                            <span class="absolute right-3 top-1/2 -translate-y-1/2 text-tech-muted text-sm font-semibold">%</span>
                        </div>
                        {{-- Hidden field untuk backend (nilai 0–1) --}}
                        <input type="hidden" name="weight" id="weightDecimal"
                               value="{{ old('weight', $kriteria->weight) }}">
                        <p class="text-xs text-tech-muted mt-1" id="weightHint">
                            Maks: <strong>{{ $maxBobot }}%</strong> &bull; Nilai desimal: <span id="decimalPreview">{{ number_format($kriteria->weight, 4) }}</span>
                        </p>
                        @error('weight') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div>
                    <label class="form-label">Deskripsi</label>
                    <textarea name="description" rows="3" class="form-input resize-none">{{ old('description', $kriteria->description) }}</textarea>
                </div>

                <div class="flex items-center gap-2">
                    <input type="checkbox" name="is_active" id="is_active" value="1"
                           {{ old('is_active', $kriteria->is_active ? '1' : '0') == '1' ? 'checked' : '' }}
                           class="w-4 h-4 rounded text-tech-primary focus:ring-tech-primary">
                    <label for="is_active" class="text-sm text-tech-dark font-medium">Kriteria aktif</label>
                </div>

                <div class="flex gap-3 pt-2">
                    <button type="submit" class="btn-primary">Simpan Perubahan</button>
                    <a href="{{ route('kriteria.index') }}" class="btn-secondary">Batal</a>
                </div>
            </form>
        </div>
    </div>

    @push('scripts')
    <script>
        const othersTotal = {{ $existingPersen }};   // total bobot kriteria lain (%)

        function syncBobot() {
            const persen  = parseFloat(document.getElementById('weightPersen').value) || 0;
            const decimal = Math.round((persen / 100) * 10000) / 10000;
            const total   = Math.round((othersTotal + persen) * 10) / 10;

            document.getElementById('weightDecimal').value      = decimal;
            document.getElementById('decimalPreview').textContent = decimal.toFixed(4);
            document.getElementById('totalDisplay').textContent   = total.toFixed(1) + '%';

            // Warna bar
            const bar = document.getElementById('bobotBar');
            bar.style.width = Math.min(total, 100) + '%';
            bar.className = 'h-2 rounded-full transition-all duration-300 ' +
                (total > 100 ? 'bg-red-500' : total === 100 ? 'bg-green-500' : 'bg-indigo-500');
        }

        // Init
        syncBobot();
    </script>
    @endpush
</x-app-layout>
