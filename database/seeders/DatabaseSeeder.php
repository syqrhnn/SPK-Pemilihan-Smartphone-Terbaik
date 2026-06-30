<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            UserSeeder::class,
            CriteriaSeeder::class,
            SmartphoneSeeder::class,
        ]);

        $this->command->info('');
        $this->command->info('✅ Database seeded successfully!');
        $this->command->info('──────────────────────────────────────────');
        $this->command->info('👤 Admin  : admin@spksmartphone.com / password');
        $this->command->info('👤 Demo   : demo@spksmartphone.com  / password');
        $this->command->info('📱 Phones : 10 smartphone dengan nilai lengkap');
        $this->command->info('📊 Bobot  : Harga 35%, RAM 25%, Baterai 20%, Kamera 20%');
        $this->command->info('──────────────────────────────────────────');
    }
}
