<?php

namespace Database\Seeders;

use App\Models\InternalApplication;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call(ApplicationCategorySeeder::class);

        $applications = [
            ['name' => 'SIMPEG', 'slug' => 'simpeg', 'description' => 'Sistem informasi kepegawaian dan layanan administrasi pegawai.', 'url' => 'https://example.com', 'category' => 'Kepegawaian', 'icon' => 'users', 'color' => '#2563EB', 'is_featured' => true, 'sort_order' => 1],
            ['name' => 'E-Kinerja', 'slug' => 'e-kinerja', 'description' => 'Pencatatan aktivitas, target, dan capaian kinerja harian.', 'url' => 'https://example.com', 'category' => 'Kepegawaian', 'icon' => 'chart', 'color' => '#7C3AED', 'is_featured' => true, 'sort_order' => 2],
            ['name' => 'Persuratan Digital', 'slug' => 'persuratan', 'description' => 'Kelola surat masuk, surat keluar, dan disposisi secara terpadu.', 'url' => 'https://example.com', 'category' => 'Administrasi', 'icon' => 'mail', 'color' => '#0891B2', 'is_featured' => true, 'sort_order' => 3],
            ['name' => 'Helpdesk TI', 'slug' => 'helpdesk-ti', 'description' => 'Laporkan kendala perangkat, jaringan, dan layanan teknologi informasi.', 'url' => 'https://example.com', 'category' => 'Layanan TI', 'icon' => 'headset', 'color' => '#EA580C', 'sort_order' => 4],
            ['name' => 'E-Arsip', 'slug' => 'e-arsip', 'description' => 'Penyimpanan dan penelusuran arsip digital organisasi.', 'url' => 'https://example.com', 'category' => 'Administrasi', 'icon' => 'archive', 'color' => '#059669', 'sort_order' => 5],
            ['name' => 'Dashboard Pimpinan', 'slug' => 'dashboard-pimpinan', 'description' => 'Ringkasan indikator utama untuk mendukung pengambilan keputusan.', 'url' => 'https://example.com', 'category' => 'Pelaporan', 'icon' => 'dashboard', 'color' => '#DC2626', 'status' => 'Pemeliharaan', 'sort_order' => 6],
        ];

        foreach ($applications as $application) {
            InternalApplication::query()->updateOrCreate(['slug' => $application['slug']], $application);
        }
    }
}
