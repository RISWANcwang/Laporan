<?php

namespace App\Http\Controllers;

use App\Models\Laporan;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;

class LaporanController extends Controller
{

    public function index(Request $request)
    {
        $query = Laporan::query();

        // Search berdasarkan judul
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where('judul', 'like', "%{$search}%")
                ->orWhere('kategori', 'like', "%{$search}%");
        }

        // Filter berdasarkan kategori
        if ($request->filled('kategori')) {
            $query->where('kategori', $request->kategori);
        }

        // Filter berdasarkan tahun
        if ($request->filled('tahun')) {
            $query->where('tahun', $request->tahun);
        }

        // Filter berdasarkan status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $laporans = $query->orderBy('created_at', 'desc')->paginate(10);

        // Ambil data untuk filter dropdown
        $kategoris = Laporan::select('kategori')->distinct()->pluck('kategori');
        $tahuns = Laporan::select('tahun')->distinct()->orderBy('tahun', 'desc')->pluck('tahun');

        return view('laporan.index', compact('laporans', 'kategoris', 'tahuns'));
    }


    public function create()
    {
        return view('laporan.create');
    }


    public function store(Request $request)
    {
        Laporan::create([
            'judul' => $request->judul,
            'kategori' => $request->kategori,
            'tahun' => $request->tahun,
            'status' => $request->status
        ]);

        return redirect()->route('laporan.index')->with('success', 'Laporan berhasil ditambahkan!');
    }


    public function edit($id)
    {
        $laporan = Laporan::findOrFail($id);

        return view('laporan.edit', compact('laporan'));
    }


    public function update(Request $request, $id)
    {
        $laporan = Laporan::findOrFail($id);

        $laporan->update([
            'judul' => $request->judul,
            'kategori' => $request->kategori,
            'tahun' => $request->tahun,
            'status' => $request->status
        ]);

        return redirect()->route('laporan.index')->with('success', 'Laporan berhasil diperbarui!');
    }


    public function destroy($id)
    {
        $laporan = Laporan::findOrFail($id);

        $laporan->delete();

        return redirect()->route('laporan.index')->with('success', 'Laporan berhasil dihapus!');
    }

    public function exportExcel(Request $request)
    {
        $query = Laporan::query();

        // Apply filters dari search & filter
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where('judul', 'like', "%{$search}%")
                ->orWhere('kategori', 'like', "%{$search}%");
        }
        if ($request->filled('kategori')) {
            $query->where('kategori', $request->kategori);
        }
        if ($request->filled('tahun')) {
            $query->where('tahun', $request->tahun);
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $laporans = $query->get();

        $data = [];
        $data[] = ['No', 'Judul', 'Kategori', 'Tahun', 'Status', 'Dibuat'];

        foreach ($laporans as $index => $laporan) {
            $data[] = [
                $index + 1,
                $laporan->judul,
                $laporan->kategori,
                $laporan->tahun,
                $laporan->status === 'published' ? 'Terbit' : 'Draft',
                $laporan->created_at->format('d-m-Y H:i')
            ];
        }

        return Excel::download(new class implements \Maatwebsite\Excel\Concerns\FromArray {
            public function __construct(private $data) {}
            public function array(): array
            {
                return $this->data;
            }
        }, 'laporan_' . date('Y-m-d_H-i-s') . '.xlsx');
    }

    public function exportPdf(Request $request)
    {
        $query = Laporan::query();

        // Apply filters dari search & filter
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where('judul', 'like', "%{$search}%")
                ->orWhere('kategori', 'like', "%{$search}%");
        }
        if ($request->filled('kategori')) {
            $query->where('kategori', $request->kategori);
        }
        if ($request->filled('tahun')) {
            $query->where('tahun', $request->tahun);
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $laporans = $query->get();

        $pdf = Pdf::loadView('laporan.export-pdf', compact('laporans'));

        return $pdf->download('laporan_' . date('Y-m-d_H-i-s') . '.pdf');
    }
}
