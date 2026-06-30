<x-app-layout>
    <x-slot name="title">Hasil Ranking SAW</x-slot>

    <!-- Header -->
    <div class="page-header flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="page-title">Hasil Ranking SAW</h1>
            <p class="page-subtitle">
                Dihitung: {{ $calculatedAt ? $calculatedAt->format('d M Y, H:i') : '-' }}
                &bull; {{ $totalPhones }} smartphone
            </p>
        </div>
        <div class="flex gap-2">
            <a href="{{ route('saw.index') }}" class="btn-secondary">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 15.75V18m-7.5-6.75h.008v.008H8.25v-.008z" />
                </svg>
                Input Penilaian
            </a>
            <form method="POST" action="{{ route('saw.reset') }}" onsubmit="return confirm('Reset semua hasil SAW?')">
                @csrf
                <button type="submit" class="btn-danger">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0l3.181 3.183a8.25 8.25 0 0013.803-3.7M4.031 9.865a8.25 8.25 0 0113.803-3.7l3.181 3.182m0-4.991v4.99" />
                    </svg>
                    Reset
                </button>
            </form>
        </div>
    </div>

    <!-- Stats -->
    <div class="grid grid-cols-3 gap-4 mb-6">
        <div class="card text-center">
            <p class="text-2xl font-bold text-tech-primary">{{ $totalPhones }}</p>
            <p class="text-xs text-tech-muted mt-1">Smartphone Diranking</p>
        </div>
        <div class="card text-center">
            <p class="text-2xl font-bold text-green-600">{{ number_format($bestPhone->final_score ?? 0, 4) }}</p>
            <p class="text-xs text-tech-muted mt-1">Skor Tertinggi</p>
        </div>
        <div class="card text-center">
            <p class="text-2xl font-bold text-violet-600">{{ number_format($avgScore ?? 0, 4) }}</p>
            <p class="text-xs text-tech-muted mt-1">Rata-rata Skor</p>
        </div>
    </div>

    <!-- Best Phone Banner -->
    @if($bestPhone && $bestPhone->smartphone)
    <div class="card mb-6 bg-tech-gradient text-white border-0">
        <div class="flex flex-col sm:flex-row items-start sm:items-center gap-4">
            <div class="flex items-center gap-4 flex-1">
                <div class="w-16 h-16 bg-white/20 rounded-2xl flex items-center justify-center flex-shrink-0 text-2xl">
                    🏆
                </div>
                <div>
                    <p class="text-indigo-200 text-xs font-semibold uppercase tracking-wider mb-1">Smartphone Terbaik untuk Anak Muda</p>
                    <h2 class="text-2xl font-bold">{{ $bestPhone->smartphone->name }}</h2>
                    <p class="text-indigo-200 text-sm">{{ $bestPhone->smartphone->brand }} &bull; Rank #1</p>
                </div>
            </div>
            <div class="text-right">
                <p class="text-indigo-200 text-xs uppercase tracking-wider">Skor Preferensi (Vi)</p>
                <p class="text-4xl font-bold">{{ number_format($bestPhone->final_score, 6) }}</p>
            </div>
        </div>
    </div>
    @endif

    <!-- Chart -->
    <div class="card mb-6">
        <h3 class="text-base font-semibold text-tech-dark mb-4 flex items-center gap-2">
            <span class="w-2 h-2 rounded-full bg-tech-primary"></span>
            Visualisasi Skor SAW
        </h3>
        <div class="relative h-72">
            <canvas id="sawChart"></canvas>
        </div>
    </div>

    <!-- Tabel Ranking Akhir -->
    <div class="card mb-6 p-0">
        <div class="px-4 sm:px-6 py-4 border-b border-tech-border">
            <h3 class="text-base font-semibold text-tech-dark">Tabel Ranking Akhir</h3>
            <p class="text-xs text-tech-muted mt-0.5">Vi = Σ (rij × wj) untuk semua kriteria j</p>
        </div>
        <div class="table-wrapper">
            <table class="table-tech">
                <thead>
                    <tr>
                        <th>Rank</th>
                        <th>Smartphone</th>
                        <th>Merek</th>
                        @foreach($criteria as $c)
                        <th>{{ $c->code }}<br><span class="text-[10px] font-normal normal-case">{{ $c->name }}</span></th>
                        @endforeach
                        <th>Skor Vi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($sawResults as $result)
                    <tr class="{{ $result->rank === 1 ? 'bg-indigo-50' : '' }}">
                        <td>
                            <div class="flex items-center justify-center w-8 h-8 rounded-full font-bold text-sm
                                {{ $result->rank === 1 ? 'bg-tech-primary text-white' :
                                   ($result->rank === 2 ? 'bg-violet-500 text-white' :
                                   ($result->rank === 3 ? 'bg-cyan-500 text-white' : 'bg-tech-light text-tech-dark')) }}">
                                {{ $result->rank }}
                            </div>
                        </td>
                        <td>
                            <div class="flex items-center gap-2">
                                @if($result->rank === 1)
                                <span>🏆</span>
                                @endif
                                <span class="font-medium text-tech-dark text-sm">{{ $result->smartphone?->name ?? '-' }}</span>
                            </div>
                        </td>
                        <td>
                            <span class="badge-tech">{{ $result->smartphone?->brand ?? '-' }}</span>
                        </td>
                        @foreach($criteria as $c)
                        <td class="text-center font-mono text-xs">
                            @php
                                $norm = $result->normalized_scores;
                                $nVal = $norm[$c->id] ?? $norm[(string)$c->id] ?? null;
                            @endphp
                            {{ $nVal !== null ? number_format($nVal, 4) : '-' }}
                        </td>
                        @endforeach
                        <td>
                            <span class="font-bold text-tech-primary font-mono">
                                {{ number_format($result->final_score, 6) }}
                            </span>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- Tabel Normalisasi -->
    <div class="card mb-6 p-0">
        <div class="px-4 sm:px-6 py-4 border-b border-tech-border">
            <h3 class="text-base font-semibold text-tech-dark">Matriks Normalisasi (rij)</h3>
            <p class="text-xs text-tech-muted mt-0.5">Benefit: xij / max(xj) &bull; Cost: min(xj) / xij</p>
        </div>
        <div class="table-wrapper">
            <table class="table-tech">
                <thead>
                    <tr>
                        <th>Smartphone</th>
                        @foreach($criteria as $c)
                        <th>{{ $c->code }} ({{ $c->type }})</th>
                        @endforeach
                    </tr>
                </thead>
                <tbody>
                    @foreach($sawResults as $result)
                    <tr>
                        <td class="font-medium text-sm">{{ $result->smartphone?->name ?? '-' }}</td>
                        @foreach($criteria as $c)
                        <td class="text-center font-mono text-xs">
                            @php
                                $norm = $result->normalized_scores;
                                $nVal = $norm[$c->id] ?? $norm[(string)$c->id] ?? null;
                            @endphp
                            {{ $nVal !== null ? number_format($nVal, 4) : '-' }}
                        </td>
                        @endforeach
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- Tabel Weighted -->
    <div class="card p-0">
        <div class="px-4 sm:px-6 py-4 border-b border-tech-border">
            <h3 class="text-base font-semibold text-tech-dark">Matriks Terbobot (vij = rij × wj)</h3>
            <p class="text-xs text-tech-muted mt-0.5">
                @foreach($criteria as $i => $c)
                    w{{ $i+1 }}={{ number_format($c->weight*100,0) }}%{{ !$loop->last ? ', ' : '' }}
                @endforeach
            </p>
        </div>
        <div class="table-wrapper">
            <table class="table-tech">
                <thead>
                    <tr>
                        <th>Smartphone</th>
                        @foreach($criteria as $c)
                        <th>{{ $c->code }} (w={{ number_format($c->weight*100,0) }}%)</th>
                        @endforeach
                        <th>Vi (Total)</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($sawResults as $result)
                    <tr class="{{ $result->rank === 1 ? 'bg-indigo-50' : '' }}">
                        <td class="font-medium text-sm">{{ $result->smartphone?->name ?? '-' }}</td>
                        @foreach($criteria as $c)
                        <td class="text-center font-mono text-xs">
                            @php
                                $wt = $result->weighted_scores;
                                $wVal = $wt[$c->id] ?? $wt[(string)$c->id] ?? null;
                            @endphp
                            {{ $wVal !== null ? number_format($wVal, 6) : '-' }}
                        </td>
                        @endforeach
                        <td class="font-bold text-tech-primary font-mono text-xs">
                            {{ number_format($result->final_score, 6) }}
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    @push('scripts')
    <script>
        new Chart(document.getElementById('sawChart'), {
            type: 'bar',
            data: {
                labels: {!! $chartLabels !!},
                datasets: [{
                    label: 'Skor Preferensi Vi',
                    data: {!! $chartValues !!},
                    backgroundColor: {!! $chartColors !!},
                    borderRadius: 10,
                    borderSkipped: false,
                }]
            },
            options: {
                indexAxis: 'y',
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        callbacks: {
                            label: (ctx) => ` Skor: ${ctx.parsed.x.toFixed(6)}`
                        }
                    }
                },
                scales: {
                    x: {
                        beginAtZero: true,
                        max: 1,
                        grid: { color: '#C7D2FE' },
                        ticks: { color: '#6366F1' }
                    },
                    y: {
                        grid: { display: false },
                        ticks: { color: '#1E1B4B', font: { size: 11 } }
                    }
                }
            }
        });
    </script>
    @endpush
</x-app-layout>
