<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Criteria;
use App\Models\Smartphone;
use App\Models\SmartphoneScore;
use App\Models\SawResult;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $stats         = $this->buildStats();
        $bestPhone     = $this->getBestPhone();
        $rankingChart  = $this->buildRankingChart();
        $weightChart   = $this->buildWeightChart();
        $scoreChart    = $this->buildScoreDistributionChart();
        $recentActivity = $this->getRecentActivity();
        $insights      = $this->generateInsights($stats, $bestPhone);

        return view('admin.dashboard', compact(
            'stats',
            'bestPhone',
            'rankingChart',
            'weightChart',
            'scoreChart',
            'recentActivity',
            'insights',
        ));
    }

    private function buildStats(): array
    {
        $totalPhone    = Smartphone::count();
        $totalKriteria = Criteria::where('is_active', true)->count();
        $totalSkorId   = SmartphoneScore::distinct()->count('smartphone_id');

        $topResult    = SawResult::with('smartphone')->where('rank', 1)->first();
        $topPhoneName = $topResult?->smartphone?->name ?? '-';
        $topScore     = $topResult ? round($topResult->final_score, 6) : null;

        return [
            'total_phone'     => $totalPhone,
            'total_kriteria'  => $totalKriteria,
            'total_scored'    => $totalSkorId,
            'best_phone_name' => $topPhoneName,
            'top_score'       => $topScore,
            'has_saw'         => $topResult !== null,
        ];
    }

    private function getBestPhone(): ?object
    {
        return SawResult::with(['smartphone' => fn($q) => $q->withTrashed()])
            ->where('rank', 1)
            ->first();
    }

    private function buildRankingChart(): array
    {
        $results = SawResult::with('smartphone')->orderBy('rank')->limit(10)->get();
        $labels  = [];
        $data    = [];
        $colors  = [
            '#4F46E5', '#7C3AED', '#06B6D4', '#10B981',
            '#F59E0B', '#EF4444', '#8B5CF6', '#3B82F6',
            '#EC4899', '#14B8A6',
        ];

        foreach ($results as $i => $result) {
            $labels[] = $result->smartphone?->name ?? "Phone #{$result->smartphone_id}";
            $data[]   = round($result->final_score, 6);
        }

        return ['labels' => $labels, 'data' => $data, 'colors' => array_slice($colors, 0, count($labels))];
    }

    private function buildWeightChart(): array
    {
        $criteria = Criteria::active()->get();
        $labels   = $criteria->pluck('name')->toArray();
        $data     = $criteria->map(fn($c) => round($c->weight * 100, 0))->toArray();
        $colors   = ['#4F46E5', '#7C3AED', '#06B6D4', '#10B981', '#F59E0B', '#EF4444'];

        return [
            'labels' => $labels,
            'data'   => $data,
            'colors' => array_slice($colors, 0, count($labels)),
        ];
    }

    private function buildScoreDistributionChart(): array
    {
        $criteriaLookup = Criteria::active()->pluck('name', 'id');
        $avgScores      = DB::table('smartphone_scores')
            ->select('criteria_id', DB::raw('AVG(score) as avg_score'))
            ->groupBy('criteria_id')
            ->get();

        $labels = [];
        $data   = [];
        foreach ($avgScores as $row) {
            $labels[] = $criteriaLookup[$row->criteria_id] ?? "C#{$row->criteria_id}";
            $data[]   = round($row->avg_score, 2);
        }

        return ['labels' => $labels, 'data' => $data, 'colors' => array_fill(0, count($labels), '#7C3AED')];
    }

    private function getRecentActivity(): array
    {
        $activity = [];

        $latestPhones = Smartphone::latest()->limit(3)->get();
        foreach ($latestPhones as $phone) {
            $activity[] = [
                'label' => "Smartphone \"{$phone->name}\" ditambahkan",
                'sub'   => $phone->brand,
                'time'  => $phone->created_at?->diffForHumans() ?? '-',
                'icon'  => 'phone',
                'color' => 'indigo',
            ];
        }

        $latestSaw = SawResult::with('calculator')->latest('calculated_at')->first();
        if ($latestSaw) {
            $by         = $latestSaw->calculator?->name ?? 'Sistem';
            $activity[] = [
                'label' => 'Perhitungan SAW dijalankan',
                'sub'   => "Oleh {$by}",
                'time'  => $latestSaw->calculated_at?->diffForHumans() ?? '-',
                'icon'  => 'calculator',
                'color' => 'cyan',
            ];
        }

        $latestScore = SmartphoneScore::with(['smartphone', 'scorer'])->latest()->first();
        if ($latestScore) {
            $phoneName  = $latestScore->smartphone?->name ?? 'Smartphone';
            $by         = $latestScore->scorer?->name ?? 'Sistem';
            $activity[] = [
                'label' => "Penilaian \"{$phoneName}\" diperbarui",
                'sub'   => "Oleh {$by}",
                'time'  => $latestScore->updated_at?->diffForHumans() ?? '-',
                'icon'  => 'star',
                'color' => 'violet',
            ];
        }

        return $activity;
    }

    private function generateInsights(array $stats, ?object $bestPhone): array
    {
        $insights = [];

        if ($bestPhone?->smartphone && $stats['top_score'] !== null) {
            $score      = number_format($stats['top_score'], 6);
            $insights[] = [
                'text'  => "\"{$bestPhone->smartphone->name}\" adalah smartphone terbaik dengan skor preferensi SAW: {$score}.",
                'badge' => 'Terbaik',
                'icon'  => 'trophy',
            ];
        }

        $totalPhone  = $stats['total_phone'];
        $totalScored = $stats['total_scored'];
        if ($totalPhone > 0) {
            $belum      = $totalPhone - $totalScored;
            if ($belum > 0) {
                $insights[] = [
                    'text'  => "{$belum} dari {$totalPhone} smartphone belum memiliki penilaian lengkap.",
                    'badge' => 'Info',
                    'icon'  => 'information-circle',
                ];
            } else {
                $insights[] = [
                    'text'  => "Semua {$totalPhone} smartphone telah dinilai. Sistem siap menghitung ranking.",
                    'badge' => 'Lengkap',
                    'icon'  => 'check-circle',
                ];
            }
        }

        $typeCounts   = Criteria::where('is_active', true)
            ->selectRaw('type, COUNT(*) as total')
            ->groupBy('type')
            ->pluck('total', 'type');
        $benefitCount = $typeCounts['benefit'] ?? 0;
        $costCount    = $typeCounts['cost'] ?? 0;

        if ($benefitCount > 0 || $costCount > 0) {
            $insights[] = [
                'text'  => "Sistem menggunakan {$benefitCount} kriteria benefit dan {$costCount} kriteria cost dalam perhitungan SAW.",
                'badge' => 'Sistem',
                'icon'  => 'adjustments',
            ];
        }

        // Bobot dinamis dari database
        $activeCriteria = Criteria::active()->get();
        if ($activeCriteria->isNotEmpty()) {
            $bobotText = $activeCriteria->map(fn($c) =>
                $c->name . ' ' . number_format($c->weight * 100, 0) . '% (' . $c->type . ')'
            )->implode(', ');
            $totalBobot = round($activeCriteria->sum('weight') * 100, 1);
            $insights[] = [
                'text'  => "Bobot kriteria: {$bobotText}. Total bobot: {$totalBobot}%.",
                'badge' => 'Bobot',
                'icon'  => 'chart-pie',
            ];
        }

        return $insights;
    }
}
