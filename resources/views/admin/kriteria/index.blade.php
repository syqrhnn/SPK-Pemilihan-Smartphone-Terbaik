<x-app-layout>
    <x-slot name="title">Data Kriteria</x-slot>

    <div class="page-header flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="page-title">Data Kriteria</h1>
            <p class="page-subtitle">Kelola kriteria dan bobot penilaian metode SAW</p>
        </div>
        <a href="{{ route('kriteria.create') }}" class="btn-primary">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
            </svg>
            Tambah Kriteria
        </a>
    </div>

    <!-- Info bobot total -->
    @php
        $totalWeight = $kriterias->sum('weight');
    @endphp
    <div class="card mb-6 bg-tech-light border-tech-border">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div class="flex flex-wrap gap-2">
                @foreach($kriterias as $k)
                <span class="badge {{ $k->type === 'benefit' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                    {{ $k->code }}: {{ $k->name }} {{ number_format($k->weight * 100, 0) }}%
                </span>
                @endforeach
            </div>
            <div class="text-sm font-semibold {{ abs($totalWeight - 1) < 0.001 ? 'text-green-600' : 'text-red-500' }}">
                Total bobot: {{ number_format($totalWeight * 100, 0) }}%
                {{ abs($totalWeight - 1) < 0.001 ? '✓' : '⚠ harus = 100%' }}
            </div>
        </div>
    </div>

    <!-- Table -->
    <div class="card p-0">
        <div class="table-wrapper">
            <table class="table-tech">
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Nama Kriteria</th>
                        <th>Tipe</th>
                        <th>Bobot</th>
                        <th>Urutan</th>
                        <th>Data Nilai</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($kriterias as $kriteria)
                    <tr>
                        <td>
                            <span class="font-bold text-tech-primary font-mono text-sm">{{ $kriteria->code }}</span>
                        </td>
                        <td>
                            <div>
                                <p class="font-medium text-tech-dark text-sm">{{ $kriteria->name }}</p>
                                @if($kriteria->description)
                                <p class="text-xs text-tech-muted line-clamp-2 max-w-xs">{{ $kriteria->description }}</p>
                                @endif
                            </div>
                        </td>
                        <td>
                            @if($kriteria->type === 'benefit')
                                <span class="badge bg-green-100 text-green-700">Benefit</span>
                            @else
                                <span class="badge bg-red-100 text-red-700">Cost</span>
                            @endif
                        </td>
                        <td>
                            <div class="flex items-center gap-2">
                                <div class="w-16 bg-tech-border rounded-full h-1.5">
                                    <div class="h-1.5 rounded-full bg-tech-primary"
                                         style="width: {{ number_format($kriteria->weight * 100, 0) }}%"></div>
                                </div>
                                <span class="text-sm font-semibold text-tech-dark">{{ number_format($kriteria->weight * 100, 0) }}%</span>
                            </div>
                        </td>
                        <td class="text-tech-muted text-sm text-center">{{ $kriteria->weight_order }}</td>
                        <td>
                            <span class="text-sm {{ $kriteria->smartphone_scores_count > 0 ? 'text-green-600 font-medium' : 'text-tech-muted' }}">
                                {{ $kriteria->smartphone_scores_count }} data
                            </span>
                        </td>
                        <td>
                            @if($kriteria->is_active)
                                <span class="badge-success">Aktif</span>
                            @else
                                <span class="badge-warning">Nonaktif</span>
                            @endif
                        </td>
                        <td>
                            <div class="flex items-center gap-1">
                                <a href="{{ route('kriteria.edit', $kriteria) }}"
                                   class="btn-icon bg-amber-50 hover:bg-amber-500 hover:text-white" title="Edit">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931z" />
                                    </svg>
                                </a>
                                @if($kriteria->smartphone_scores_count === 0)
                                <form method="POST" action="{{ route('kriteria.destroy', $kriteria) }}"
                                      onsubmit="return confirm('Hapus kriteria ini?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn-icon bg-red-50 hover:bg-red-500 hover:text-white" title="Hapus">
                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916" />
                                        </svg>
                                    </button>
                                </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center py-10 text-tech-muted">
                            Belum ada kriteria.
                            <a href="{{ route('kriteria.create') }}" class="text-tech-primary font-medium hover:underline ml-1">Tambah sekarang</a>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($kriterias->hasPages())
        <div class="px-4 py-3 border-t border-tech-border">
            {{ $kriterias->links() }}
        </div>
        @endif
    </div>
</x-app-layout>
