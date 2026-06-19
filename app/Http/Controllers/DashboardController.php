<?php

namespace App\Http\Controllers;

use App\Models\Laporan;
use App\Models\DataKesehatan;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $totalLaporan = Laporan::count();
        $totalDataKesehatan = DataKesehatan::count();

        // Chart 1: Laporan by Kategori
        $laporanByKategori = Laporan::select('kategori', DB::raw('count(*) as total'))
            ->groupBy('kategori')
            ->get();

        // Chart 2: Laporan by Tahun
        $laporanByTahun = Laporan::select('tahun', DB::raw('count(*) as total'))
            ->groupBy('tahun')
            ->orderBy('tahun', 'asc')
            ->get();

        // Chart 3: Data Kesehatan by Penyakit
        $dataByPenyakit = DataKesehatan::select('nama_penyakit', DB::raw('sum(jumlah_kasus) as total'))
            ->groupBy('nama_penyakit')
            ->orderByRaw('total DESC')
            ->limit(10)
            ->get();

        // Chart 4: Data Kesehatan by Kecamatan
        $dataByKecamatan = DataKesehatan::select('kecamatan', DB::raw('sum(jumlah_kasus) as total'))
            ->groupBy('kecamatan')
            ->orderByRaw('total DESC')
            ->get();

        // Prepare data for Chart.js
        $chartLaporanKategori = [
            'labels' => $laporanByKategori->pluck('kategori')->toArray(),
            'data' => $laporanByKategori->pluck('total')->toArray(),
        ];

        $chartLaporanTahun = [
            'labels' => $laporanByTahun->pluck('tahun')->toArray(),
            'data' => $laporanByTahun->pluck('total')->toArray(),
        ];

        $chartDataPenyakit = [
            'labels' => $dataByPenyakit->pluck('nama_penyakit')->toArray(),
            'data' => $dataByPenyakit->pluck('total')->toArray(),
        ];

        $chartDataKecamatan = [
            'labels' => $dataByKecamatan->pluck('kecamatan')->toArray(),
            'data' => $dataByKecamatan->pluck('total')->toArray(),
        ];

        return view('dashboard', [
            'totalLaporan' => $totalLaporan,
            'totalDataKesehatan' => $totalDataKesehatan,
            'chartLaporanKategori' => json_encode($chartLaporanKategori),
            'chartLaporanTahun' => json_encode($chartLaporanTahun),
            'chartDataPenyakit' => json_encode($chartDataPenyakit),
            'chartDataKecamatan' => json_encode($chartDataKecamatan),
        ]);
    }
}
