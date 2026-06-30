<x-app-layout>
    <x-slot name="title">Data Smartphone</x-slot>

    <!-- Header -->
    <div class="page-header flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="page-title">Data Smartphone</h1>
            <p class="page-subtitle">Kelola daftar smartphone yang akan dievaluasi</p>
        </div>
        <a href="{{ route('smartphone.create') }}" class="btn-primary">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
            </svg>
            Tambah Smartphone
        </a>
    </div>

    <!-- Filter & Search -->
    <div class="card mb-6">
        <form method="GET" action="{{ route('smartphone.index') }}" class="flex flex-wrap gap-3">
            <input type="text" name="search" value="{{ $search }}" placeholder="Cari nama / merek..."
                   class="form-input flex-1 min-w-48">
            <select name="brand" class="form-select w-40">
                <option value="all">Semua Merek</option>
                @foreach($brands as $b)
                    <option value="{{ $b }}" {{ $brand === $b ? 'selected' : '' }}>{{ $b }}</option>
                @endforeach
            </select>
            <select name="status" class="form-select w-36">
                <option value="all">Semua Status</option>
                <option value="active" {{ $status === 'active' ? 'selected' : '' }}>Aktif</option>
                <option value="inactive" {{ $status === 'inactive' ? 'selected' : '' }}>Nonaktif</option>
            </select>
            <button type="submit" class="btn-primary">Filter</button>
            @if($search || ($brand && $brand !== 'all') || ($status && $status !== 'all'))
                <a href="{{ route('smartphone.index') }}" class="btn-secondary">Reset</a>
            @endif
        </form>
    </div>

    <!-- Table -->
    <div class="card p-0">
        <div class="table-wrapper">
            <table class="table-tech">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Smartphone</th>
                        <th>Merek</th>
                        <th>Tahun</th>
                        <th>Nilai</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($smartphones as $i => $phone)
                    <tr>
                        <td class="text-tech-muted text-xs">{{ $smartphones->firstItem() + $i }}</td>
                        <td>
                            <div class="flex items-center gap-3">
                                <div class="w-9 h-9 bg-tech-light rounded-xl flex items-center justify-center flex-shrink-0">
                                    <svg class="w-4 h-4 text-tech-primary" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 1.5H8.25A2.25 2.25 0 006 3.75v16.5a2.25 2.25 0 002.25 2.25h7.5A2.25 2.25 0 0018 20.25V3.75a2.25 2.25 0 00-2.25-2.25H13.5m-3 0V3h3V1.5m-3 0h3" />
                                    </svg>
                                </div>
                                <div>
                                    <p class="font-medium text-tech-dark text-sm">{{ $phone->name }}</p>
                                    @if($phone->trashed())
                                        <span class="badge-danger text-xs">Dihapus</span>
                                    @endif
                                </div>
                            </div>
                        </td>
                        <td>
                            <span class="badge-tech">{{ $phone->brand }}</span>
                        </td>
                        <td class="text-tech-muted text-sm">{{ $phone->release_year ?? '-' }}</td>
                        <td>
                            <span class="text-sm font-medium {{ $phone->scores_count > 0 ? 'text-green-600' : 'text-tech-muted' }}">
                                {{ $phone->scores_count }} kriteria
                            </span>
                        </td>
                        <td>
                            @if($phone->status === 'active')
                                <span class="badge-success">Aktif</span>
                            @else
                                <span class="badge-warning">Nonaktif</span>
                            @endif
                        </td>
                        <td>
                            <div class="flex items-center gap-1">
                                @if(!$phone->trashed())
                                <a href="{{ route('smartphone.show', $phone) }}"
                                   class="btn-icon bg-tech-light hover:bg-tech-primary hover:text-white" title="Detail">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    </svg>
                                </a>
                                <a href="{{ route('smartphone.edit', $phone) }}"
                                   class="btn-icon bg-amber-50 hover:bg-amber-500 hover:text-white" title="Edit">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931z" />
                                    </svg>
                                </a>
                                <form method="POST" action="{{ route('smartphone.destroy', $phone) }}" onsubmit="return confirm('Hapus smartphone ini?')">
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
                        <td colspan="7" class="text-center py-10 text-tech-muted">
                            Belum ada data smartphone.
                            <a href="{{ route('smartphone.create') }}" class="text-tech-primary font-medium hover:underline ml-1">Tambah sekarang</a>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($smartphones->hasPages())
        <div class="px-4 py-3 border-t border-tech-border">
            {{ $smartphones->links() }}
        </div>
        @endif
    </div>
</x-app-layout>
