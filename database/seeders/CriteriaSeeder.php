<?php

namespace Database\Seeders;

use App\Models\Criteria;
use Illuminate\Database\Seeder;

class CriteriaSeeder extends Seeder
{
    public function run(): void
    {
        $criteriaData = [
            [
                'code'         => 'C1',
                'name'         => 'Harga',
                'type'         => 'cost',
                'description'  => 'Harga smartphone dalam Rupiah. Semakin murah semakin baik (cost). Nilai yang diinput adalah harga asli dalam Rupiah.',
                'weight'       => 0.35,
                'weight_order' => 1,
                'is_active'    => true,
            ],
            [
                'code'         => 'C2',
                'name'         => 'RAM',
                'type'         => 'benefit',
                'description'  => 'Kapasitas RAM dalam GB. Semakin besar semakin baik untuk multitasking dan performa (benefit).',
                'weight'       => 0.25,
                'weight_order' => 2,
                'is_active'    => true,
            ],
            [
                'code'         => 'C3',
                'name'         => 'Baterai',
                'type'         => 'benefit',
                'description'  => 'Kapasitas baterai dalam mAh. Semakin besar semakin tahan lama (benefit).',
                'weight'       => 0.20,
                'weight_order' => 3,
                'is_active'    => true,
            ],
            [
                'code'         => 'C4',
                'name'         => 'Kamera',
                'type'         => 'benefit',
                'description'  => 'Resolusi kamera utama dalam Megapixel (MP). Semakin tinggi semakin baik kualitas foto (benefit).',
                'weight'       => 0.20,
                'weight_order' => 4,
                'is_active'    => true,
            ],
        ];

        foreach ($criteriaData as $criteria) {
            Criteria::updateOrCreate(['code' => $criteria['code']], $criteria);
        }
    }
}
