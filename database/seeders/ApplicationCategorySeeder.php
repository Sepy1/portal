<?php

namespace Database\Seeders;

use App\Models\ApplicationCategory;
use Illuminate\Database\Seeder;

class ApplicationCategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        foreach (['Administrasi', 'Kepegawaian', 'Layanan TI', 'Pelaporan'] as $name) {
            ApplicationCategory::query()->firstOrCreate(['name' => $name]);
        }
    }
}
