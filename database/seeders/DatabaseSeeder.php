<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Laporan;
use App\Models\DataKesehatan;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Buat user admin untuk testing
        User::create([
            'name' => 'Admin',
            'email' => 'admin@example.com',
            'password' => Hash::make('password123'),
        ]);

        // Buat user test tambahan
        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        // Buat test data Laporan
        Laporan::create([
            'judul' => 'Laporan Kesehatan Q1 2026',
            'kategori' => 'Laporan Bulanan',
            'tahun' => 2026,
            'status' => 'published',
        ]);

        Laporan::create([
            'judul' => 'Laporan Kesehatan Q2 2026',
            'kategori' => 'Laporan Bulanan',
            'tahun' => 2026,
            'status' => 'draft',
        ]);

        Laporan::create([
            'judul' => 'Laporan Tahunan 2025',
            'kategori' => 'Laporan Tahunan',
            'tahun' => 2025,
            'status' => 'published',
        ]);

        // Buat test data DataKesehatan
        DataKesehatan::create([
            'nama_penyakit' => 'COVID-19',
            'jumlah_kasus' => 150,
            'tahun' => 2026,
            'kecamatan' => 'Kecamatan A',
        ]);

        DataKesehatan::create([
            'nama_penyakit' => 'Demam Berdarah',
            'jumlah_kasus' => 45,
            'tahun' => 2026,
            'kecamatan' => 'Kecamatan A',
        ]);

        DataKesehatan::create([
            'nama_penyakit' => 'COVID-19',
            'jumlah_kasus' => 120,
            'tahun' => 2026,
            'kecamatan' => 'Kecamatan B',
        ]);

        DataKesehatan::create([
            'nama_penyakit' => 'Demam Berdarah',
            'jumlah_kasus' => 60,
            'tahun' => 2026,
            'kecamatan' => 'Kecamatan B',
        ]);

        DataKesehatan::create([
            'nama_penyakit' => 'Diare',
            'jumlah_kasus' => 30,
            'tahun' => 2025,
            'kecamatan' => 'Kecamatan A',
        ]);

        // Tambah lebih banyak data untuk test pagination
        for ($i = 1; $i <= 20; $i++) {
            DataKesehatan::create([
                'nama_penyakit' => ['Tifus', 'Campak', 'Pertusis', 'Morbili', 'Hepatitis'][rand(0, 4)],
                'jumlah_kasus' => rand(10, 100),
                'tahun' => 2026,
                'kecamatan' => ['Kecamatan A', 'Kecamatan B', 'Kecamatan C', 'Kecamatan D'][rand(0, 3)],
            ]);
        }
    }
}
