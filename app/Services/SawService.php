<?php

namespace App\Services;

use App\Models\Criteria;
use App\Models\Smartphone;
use App\Models\SmartphoneScore;
use App\Models\SawResult;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class SawService
{
    /*
    |--------------------------------------------------------------------------
    | Public Entry Points
    |--------------------------------------------------------------------------
    */

    public function calculateAndSave(): array
    {
        $criteria = Criteria::active()->get();
        if ($criteria->isEmpty()) {
            return ['success' => false, 'message' => 'Tidak ada kriteria aktif.', 'data' => null];
        }

        $smartphones = Smartphone::active()
            ->with(['scores.criteria'])
            ->has('scores')
            ->get();

        if ($smartphones->count() < 2) {
            return [
                'success' => false,
                'message' => 'Minimal 2 smartphone yang sudah dinilai diperlukan untuk perhitungan SAW.',
                'data'    => null,
            ];
        }

        $result = $this->runCalculation($criteria, $smartphones);
        $this->persistResults($result['ranked']);

        return [
            'success' => true,
            'message' => 'Perhitungan SAW berhasil! ' . $smartphones->count() . ' smartphone telah diranking.',
            'data'    => $result,
        ];
    }

    public function getStoredResults(): ?array
    {
        $sawResults = SawResult::with('smartphone')->ranked()->get();
        if ($sawResults->isEmpty()) {
            return null;
        }

        $criteria = Criteria::active()->get();

        return [
            'results'  => $sawResults,
            'criteria' => $criteria,
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | Core SAW Calculation
    |--------------------------------------------------------------------------
    */

    public function runCalculation(Collection $criteria, Collection $smartphones): array
    {
        $criteriaIds   = $criteria->pluck('id')->toArray();
        $phoneIds      = $smartphones->pluck('id')->toArray();
        $criteriaTypes = $criteria->pluck('type', 'id')->toArray();
        $weights       = $criteria->pluck('weight', 'id')->toArray();

        // Step 1: Decision matrix
        $decisionMatrix = $this->buildDecisionMatrix($phoneIds, $criteriaIds, $smartphones);

        // Step 2: Max & Min values
        $maxValues = $this->calculateMaxValues($criteriaIds, $decisionMatrix, $phoneIds);
        $minValues = $this->calculateMinValues($criteriaIds, $decisionMatrix, $phoneIds);

        // Step 3: Normalisasi
        $normalizedMatrix = $this->normalizeMatrix(
            $phoneIds, $criteriaIds, $decisionMatrix, $maxValues, $minValues, $criteriaTypes
        );

        // Step 4: Weighted normalization
        $weightedMatrix = $this->calculateWeightedMatrix(
            $phoneIds, $criteriaIds, $normalizedMatrix, $weights
        );

        // Step 5: Preference values
        $preferenceValues = $this->calculatePreferenceValues($phoneIds, $criteriaIds, $weightedMatrix);

        // Step 6: Ranking
        $ranked = $this->rankAlternatives($smartphones, $preferenceValues, $normalizedMatrix, $weightedMatrix, $criteriaIds);

        return [
            'criteria'        => $criteria,
            'smartphones'     => $smartphones,
            'weights'         => $weights,
            'decision_matrix' => $decisionMatrix,
            'max_values'      => $maxValues,
            'min_values'      => $minValues,
            'criteria_types'  => $criteriaTypes,
            'normalized'      => $normalizedMatrix,
            'weighted'        => $weightedMatrix,
            'preference'      => $preferenceValues,
            'ranked'          => $ranked,
        ];
    }

    public function buildDecisionMatrix(array $phoneIds, array $criteriaIds, Collection $smartphones): array
    {
        $matrix = [];
        foreach ($phoneIds as $phoneId) {
            foreach ($criteriaIds as $criteriaId) {
                $matrix[$phoneId][$criteriaId] = 0;
            }
        }
        foreach ($smartphones as $phone) {
            foreach ($phone->scores as $score) {
                if (in_array($score->criteria_id, $criteriaIds)) {
                    $matrix[$phone->id][$score->criteria_id] = (float) $score->score;
                }
            }
        }
        return $matrix;
    }

    public function calculateMaxValues(array $criteriaIds, array $decisionMatrix, array $phoneIds): array
    {
        $maxValues = [];
        foreach ($criteriaIds as $criteriaId) {
            $max = 0;
            foreach ($phoneIds as $phoneId) {
                $val = $decisionMatrix[$phoneId][$criteriaId] ?? 0;
                if ($val > $max) $max = $val;
            }
            $maxValues[$criteriaId] = $max > 0 ? $max : 1;
        }
        return $maxValues;
    }

    public function calculateMinValues(array $criteriaIds, array $decisionMatrix, array $phoneIds): array
    {
        $minValues = [];
        foreach ($criteriaIds as $criteriaId) {
            $values = [];
            foreach ($phoneIds as $phoneId) {
                $val = $decisionMatrix[$phoneId][$criteriaId] ?? 0;
                if ($val > 0) $values[] = $val;
            }
            $minValues[$criteriaId] = count($values) > 0 ? min($values) : 1;
        }
        return $minValues;
    }

    public function normalizeMatrix(
        array $phoneIds, array $criteriaIds, array $decisionMatrix,
        array $maxValues, array $minValues, array $criteriaTypes
    ): array {
        $normalized = [];
        foreach ($phoneIds as $phoneId) {
            foreach ($criteriaIds as $criteriaId) {
                $xij  = $decisionMatrix[$phoneId][$criteriaId] ?? 0;
                $type = $criteriaTypes[$criteriaId] ?? 'benefit';

                if ($type === 'cost') {
                    $minXj = $minValues[$criteriaId] ?? 1;
                    $normalized[$phoneId][$criteriaId] = $xij > 0 ? $minXj / $xij : 0;
                } else {
                    $maxXj = $maxValues[$criteriaId] > 0 ? $maxValues[$criteriaId] : 1;
                    $normalized[$phoneId][$criteriaId] = $xij / $maxXj;
                }
            }
        }
        return $normalized;
    }

    public function calculateWeightedMatrix(
        array $phoneIds, array $criteriaIds, array $normalizedMatrix, array $weights
    ): array {
        $weighted = [];
        foreach ($phoneIds as $phoneId) {
            foreach ($criteriaIds as $criteriaId) {
                $rij = $normalizedMatrix[$phoneId][$criteriaId] ?? 0;
                $wj  = $weights[$criteriaId] ?? 0;
                $weighted[$phoneId][$criteriaId] = $rij * $wj;
            }
        }
        return $weighted;
    }

    public function calculatePreferenceValues(array $phoneIds, array $criteriaIds, array $weightedMatrix): array
    {
        $preferences = [];
        foreach ($phoneIds as $phoneId) {
            $sum = 0;
            foreach ($criteriaIds as $criteriaId) {
                $sum += $weightedMatrix[$phoneId][$criteriaId] ?? 0;
            }
            $preferences[$phoneId] = $sum;
        }
        return $preferences;
    }

    public function rankAlternatives(
        Collection $smartphones, array $preferenceValues,
        array $normalizedMatrix, array $weightedMatrix, array $criteriaIds
    ): array {
        arsort($preferenceValues);
        $ranked = [];
        $rank   = 1;
        foreach ($preferenceValues as $phoneId => $preferenceValue) {
            $phone    = $smartphones->firstWhere('id', $phoneId);
            $ranked[] = [
                'rank'             => $rank,
                'smartphone_id'    => $phoneId,
                'smartphone'       => $phone,
                'preference_value' => $preferenceValue,
                'normalized'       => $normalizedMatrix[$phoneId] ?? [],
                'weighted'         => $weightedMatrix[$phoneId] ?? [],
            ];
            $rank++;
        }
        return $ranked;
    }

    public function persistResults(array $ranked): void
    {
        DB::transaction(function () use ($ranked) {
            foreach ($ranked as $item) {
                SawResult::updateOrCreate(
                    ['smartphone_id' => $item['smartphone_id']],
                    [
                        'final_score'       => $item['preference_value'],
                        'rank'              => $item['rank'],
                        'normalized_scores' => $item['normalized'],
                        'weighted_scores'   => $item['weighted'],
                        'calculated_by'     => Auth::id(),
                        'calculated_at'     => now(),
                    ]
                );
            }
            $rankedIds = array_column($ranked, 'smartphone_id');
            SawResult::whereNotIn('smartphone_id', $rankedIds)->delete();
        });
    }

    /*
    |--------------------------------------------------------------------------
    | Helpers
    |--------------------------------------------------------------------------
    */

    public function getSmartphonesWithScores(): Collection
    {
        return Smartphone::active()
            ->with(['scores.criteria'])
            ->orderBy('brand')
            ->orderBy('name')
            ->get();
    }

    public function getScoringCompleteness(Collection $smartphones, Collection $criteria): array
    {
        $totalCriteria = $criteria->count();
        $completeness  = [];
        foreach ($smartphones as $phone) {
            $filledCount             = $phone->scores->count();
            $completeness[$phone->id] = [
                'filled'   => $filledCount,
                'total'    => $totalCriteria,
                'percent'  => $totalCriteria > 0 ? round(($filledCount / $totalCriteria) * 100) : 0,
                'complete' => $filledCount >= $totalCriteria,
            ];
        }
        return $completeness;
    }

    public function getScoreLookup(int $smartphoneId): array
    {
        return SmartphoneScore::where('smartphone_id', $smartphoneId)
            ->pluck('score', 'criteria_id')
            ->toArray();
    }
}
