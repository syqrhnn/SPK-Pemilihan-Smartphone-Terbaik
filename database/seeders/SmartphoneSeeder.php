<?php

namespace Database\Seeders;

use App\Models\Smartphone;
use App\Models\SmartphoneScore;
use App\Models\Criteria;
use Illuminate\Database\Seeder;

class SmartphoneSeeder extends Seeder
{
    public function run(): void
    {
        $smartphones = [
            ['name' => 'Samsung Galaxy A55', 'brand' => 'Samsung', 'release_year' => '2024'],
            ['name' => 'Xiaomi Redmi Note 13 Pro', 'brand' => 'Xiaomi', 'release_year' => '2024'],
            ['name' => 'OPPO Reno 11', 'brand' => 'OPPO', 'release_year' => '2024'],
            ['name' => 'Vivo V30', 'brand' => 'Vivo', 'release_year' => '2024'],
            ['name' => 'Realme 12 Pro+', 'brand' => 'Realme', 'release_year' => '2024'],
            ['name' => 'iPhone 15', 'brand' => 'Apple', 'release_year' => '2023'],
            ['name' => 'Samsung Galaxy A35', 'brand' => 'Samsung', 'release_year' => '2024'],
            ['name' => 'Xiaomi POCO X6 Pro', 'brand' => 'Xiaomi', 'release_year' => '2024'],
            ['name' => 'OPPO A3 Pro', 'brand' => 'OPPO', 'release_year' => '2024'],
            ['name' => 'Infinix Hot 40 Pro', 'brand' => 'Infinix', 'release_year' => '2024'],
        ];

        // Nilai aktual: [harga (Rp), RAM (GB), Baterai (mAh), Kamera (MP)]
        $scores = [
            'Samsung Galaxy A55'          => [5499000,  8, 5000,  50],
            'Xiaomi Redmi Note 13 Pro'    => [3499000, 12, 5100, 200],
            'OPPO Reno 11'                => [5999000,  8, 4800,  64],
            'Vivo V30'                    => [5299000,  8, 5000,  50],
            'Realme 12 Pro+'              => [5499000, 12, 5000,  50],
            'iPhone 15'                   => [15999000, 6, 3877,  48],
            'Samsung Galaxy A35'          => [4499000,  6, 5000,  50],
            'Xiaomi POCO X6 Pro'          => [4999000, 12, 5000,  64],
            'OPPO A3 Pro'                 => [2999000,  8, 5000,  50],
            'Infinix Hot 40 Pro'          => [2499000,  8, 5000,  50],
        ];

        $criteria = Criteria::active()->get()->keyBy('weight_order');
        // C1=harga(cost), C2=RAM(benefit), C3=baterai(benefit), C4=kamera(benefit)
        $criteriaList = $criteria->values();

        foreach ($smartphones as $data) {
            $smartphone = Smartphone::updateOrCreate(
                ['name' => $data['name']],
                array_merge($data, ['status' => 'active'])
            );

            $scoreValues = $scores[$data['name']] ?? null;
            if ($scoreValues && $criteriaList->count() >= 4) {
                for ($i = 0; $i < 4; $i++) {
                    $criterion = $criteriaList->get($i);
                    if ($criterion) {
                        SmartphoneScore::updateOrCreate(
                            [
                                'smartphone_id' => $smartphone->id,
                                'criteria_id'   => $criterion->id,
                            ],
                            ['score' => $scoreValues[$i]]
                        );
                    }
                }
            }
        }
    }
}
