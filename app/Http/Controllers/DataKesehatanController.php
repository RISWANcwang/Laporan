<?php

namespace App\Http\Controllers;

use App\Models\DataKesehatan;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;

class DataKesehatanController extends Controller
{
    public function index(Request $request)
    {
        $query = DataKesehatan::query();

        // Search berdasarkan nama penyakit atau kecamatan
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where('nama_penyakit', 'like', "%{$search}%")
                ->orWhere('kecamatan', 'like', "%{$search}%");
        }

        // Filter berdasarkan kecamatan
        if ($request->filled('kecamatan')) {
            $query->where('kecamatan', $request->kecamatan);
        }

        // Filter berdasarkan tahun
        if ($request->filled('tahun')) {
            $query->where('tahun', $request->tahun);
        }

        // Hitung statistik sebelum pagination
        $totalKasus = (clone $query)->sum('jumlah_kasus');
        $totalKecamatan = (clone $query)->select('kecamatan')->distinct()->count();

        $dataKesehatan = $query->orderBy('created_at', 'desc')->paginate(10);

        // Ambil data untuk filter dropdown
        $kecamatans = DataKesehatan::select('kecamatan')->distinct()->pluck('kecamatan');
        $tahuns = DataKesehatan::select('tahun')->distinct()->orderBy('tahun', 'desc')->pluck('tahun');

        return view('data-kesehatan.index', compact(
            'dataKesehatan',
            'totalKasus',
            'totalKecamatan',
            'kecamatans',
            'tahuns'
        ));
    }

    public function create()
    {
        return view('data-kesehatan.create');
    }

    public function store(Request $request)
    {
        DataKesehatan::create([
            'nama_penyakit' => $request->nama_penyakit,
            'jumlah_kasus' => $request->jumlah_kasus,
            'tahun' => $request->tahun,
            'kecamatan' => $request->kecamatan
        ]);

        return redirect()->route('data-kesehatan.index')
            ->with('success', 'Data berhasil ditambahkan');
    }

    public function edit($id)
    {
        $data = DataKesehatan::findOrFail($id);

        return view('data-kesehatan.edit', compact('data'));
    }

    public function update(Request $request, $id)
    {
        $data = DataKesehatan::findOrFail($id);

        $data->update([
            'nama_penyakit' => $request->nama_penyakit,
            'jumlah_kasus' => $request->jumlah_kasus,
            'tahun' => $request->tahun,
            'kecamatan' => $request->kecamatan
        ]);

        return redirect()->route('data-kesehatan.index')
            ->with('success', 'Data berhasil diperbarui');
    }

    public function destroy($id)
    {
        $data = DataKesehatan::findOrFail($id);

        $data->delete();

        return redirect()->route('data-kesehatan.index')
            ->with('success', 'Data berhasil dihapus');
    }

    public function exportExcel(Request $request)
    {
        $query = DataKesehatan::query();

        // Apply filters dari search & filter
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where('nama_penyakit', 'like', "%{$search}%")
                ->orWhere('kecamatan', 'like', "%{$search}%");
        }
        if ($request->filled('kecamatan')) {
            $query->where('kecamatan', $request->kecamatan);
        }
        if ($request->filled('tahun')) {
            $query->where('tahun', $request->tahun);
        }

        $dataList = $query->get();

        $data = [];
        $data[] = ['No', 'Nama Penyakit', 'Jumlah Kasus', 'Tahun', 'Kecamatan', 'Dibuat'];

        foreach ($dataList as $index => $item) {
            $data[] = [
                $index + 1,
                $item->nama_penyakit,
                $item->jumlah_kasus,
                $item->tahun,
                $item->kecamatan,
                $item->created_at->format('d-m-Y H:i')
            ];
        }

        return Excel::download(new class implements \Maatwebsite\Excel\Concerns\FromArray {
            public function __construct(private $data) {}
            public function array(): array
            {
                return $this->data;
            }
        }, 'data-kesehatan_' . date('Y-m-d_H-i-s') . '.xlsx');
    }

    public function exportPdf(Request $request)
    {
        $query = DataKesehatan::query();

        // Apply filters dari search & filter
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where('nama_penyakit', 'like', "%{$search}%")
                ->orWhere('kecamatan', 'like', "%{$search}%");
        }
        if ($request->filled('kecamatan')) {
            $query->where('kecamatan', $request->kecamatan);
        }
        if ($request->filled('tahun')) {
            $query->where('tahun', $request->tahun);
        }

        $dataKesehatan = $query->get();

        $pdf = Pdf::loadView('data-kesehatan.export-pdf', compact('dataKesehatan'));

        return $pdf->download('data-kesehatan_' . date('Y-m-d_H-i-s') . '.pdf');
    }
}
