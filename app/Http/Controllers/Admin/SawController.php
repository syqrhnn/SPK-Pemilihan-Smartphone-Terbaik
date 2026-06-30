<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Criteria;
use App\Models\SmartphoneScore;
use App\Models\SawResult;
use App\Services\SawService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class SawController extends Controller
{
    public function __construct(protected SawService $sawService) {}

    public function index()
    {
        $criteria     = Criteria::active()->get();
        $smartphones  = $this->sawService->getSmartphonesWithScores();
        $completeness = $this->sawService->getScoringCompleteness($smartphones, $criteria);

        $totalPhones    = $smartphones->count();
        $completedPhones = collect($completeness)->where('complete', true)->count();
        $totalCriteria  = $criteria->count();

        return view('admin.saw.index', compact(
            'criteria', 'smartphones', 'completeness',
            'totalPhones', 'completedPhones', 'totalCriteria'
        ));
    }

    public function storeScore(Request $request)
    {
        $criteria = Criteria::active()->get();

        $rules = ['smartphone_id' => 'required|exists:smartphones,id'];
        foreach ($criteria as $criterion) {
            $rules["scores.{$criterion->id}"] = 'required|numeric|min:0';
        }

        $request->validate($rules, [
            'smartphone_id.required' => 'Pilih smartphone terlebih dahulu.',
            'smartphone_id.exists'   => 'Smartphone tidak ditemukan.',
            'scores.*.required'      => 'Semua nilai kriteria wajib diisi.',
            'scores.*.numeric'       => 'Nilai harus berupa angka.',
            'scores.*.min'           => 'Nilai tidak boleh negatif.',
        ]);

        $smartphoneId = (int) $request->smartphone_id;
        $scores       = $request->input('scores', []);

        DB::transaction(function () use ($smartphoneId, $scores) {
            foreach ($scores as $criteriaId => $score) {
                SmartphoneScore::updateOrCreate(
                    ['smartphone_id' => $smartphoneId, 'criteria_id' => (int) $criteriaId],
                    ['score' => (float) $score, 'scored_by' => Auth::id()]
                );
            }
        });

        $phoneName = \App\Models\Smartphone::find($smartphoneId)?->name ?? "ID #{$smartphoneId}";
        return back()->with('success', "Nilai penilaian untuk \"{$phoneName}\" berhasil disimpan.");
    }

    public function calculate()
    {
        try {
            $result = $this->sawService->calculateAndSave();
        } catch (\Throwable $e) {
            return back()->with('error', 'Terjadi kesalahan saat menghitung SAW: ' . $e->getMessage());
        }

        if (!$result['success']) {
            return back()->with('error', $result['message']);
        }

        return redirect()->route('saw.results')->with('success', $result['message']);
    }

    public function results()
    {
        $storedResults = $this->sawService->getStoredResults();

        if (!$storedResults) {
            return redirect()->route('saw.index')
                ->with('error', 'Belum ada hasil perhitungan SAW. Silakan hitung SAW terlebih dahulu.');
        }

        $sawResults  = $storedResults['results'];
        $criteria    = $storedResults['criteria'];

        $chartLabels = $sawResults->map(fn($r) => $r->smartphone->name ?? '-')->toJson();
        $chartValues = $sawResults->map(fn($r) => round($r->final_score, 6))->toJson();
        $chartColors = $this->generateChartColors($sawResults->count());

        $bestPhone   = $sawResults->first();
        $totalPhones = $sawResults->count();
        $avgScore    = $sawResults->avg('final_score');
        $calculatedAt = $sawResults->first()?->calculated_at;

        return view('admin.saw.results', compact(
            'sawResults', 'criteria',
            'chartLabels', 'chartValues', 'chartColors',
            'bestPhone', 'totalPhones', 'avgScore', 'calculatedAt'
        ));
    }

    public function reset()
    {
        SawResult::query()->delete();
        return redirect()->route('saw.index')
            ->with('success', 'Semua hasil SAW telah direset. Silakan hitung ulang.');
    }

    protected function generateChartColors(int $count): string
    {
        $palette = [
            'rgba(79, 70, 229, 0.85)',
            'rgba(124, 58, 237, 0.85)',
            'rgba(6, 182, 212, 0.85)',
            'rgba(16, 185, 129, 0.85)',
            'rgba(245, 158, 11, 0.85)',
            'rgba(239, 68, 68, 0.85)',
            'rgba(139, 92, 246, 0.85)',
            'rgba(59, 130, 246, 0.85)',
        ];
        $colors = [];
        for ($i = 0; $i < $count; $i++) {
            $colors[] = $palette[$i % count($palette)];
        }
        return json_encode($colors);
    }
}
