@extends('layouts.app')

@section('title', 'Data Kesehatan')

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h2>Data Kesehatan</h2>
                    <a href="{{ route('data-kesehatan.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus"></i> Tambah Data
                    </a>
                </div>

                <!-- Form Search & Filter -->
                <div class="card mb-4">
                    <div class="card-body">
                        <form method="GET" action="{{ route('data-kesehatan.index') }}">
                            <div class="row g-3">
                                <div class="col-md-4">
                                    <label class="form-label">Cari Penyakit/Kecamatan</label>
                                    <input type="text" name="search" class="form-control"
                                        placeholder="Masukkan nama penyakit atau kecamatan" value="{{ request('search') }}">
                                </div>

                                <div class="col-md-3">
                                    <label class="form-label">Kecamatan</label>
                                    <select name="kecamatan" class="form-select">
                                        <option value="">-- Semua --</option>
                                        @foreach ($kecamatans as $kec)
                                            <option value="{{ $kec }}"
                                                {{ request('kecamatan') === $kec ? 'selected' : '' }}>
                                                {{ $kec }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="col-md-3">
                                    <label class="form-label">Tahun</label>
                                    <select name="tahun" class="form-select">
                                        <option value="">-- Semua --</option>
                                        @foreach ($tahuns as $thn)
                                            <option value="{{ $thn }}"
                                                {{ request('tahun') == $thn ? 'selected' : '' }}>
                                                {{ $thn }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="col-md-2">
                                    <label class="form-label">&nbsp;</label>
                                    <div class="d-flex gap-2">
                                        <button type="submit" class="btn btn-primary w-100">
                                            <i class="fas fa-search"></i> Cari
                                        </button>
                                        <a href="{{ route('data-kesehatan.index') }}" class="btn btn-secondary">
                                            <i class="fas fa-redo"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Export Buttons -->
                <div class="mb-3">
                    <a href="{{ route('data-kesehatan.export.excel', request()->query()) }}" class="btn btn-success">
                        <i class="fas fa-file-excel"></i> Export Excel
                    </a>
                    <a href="{{ route('data-kesehatan.export.pdf', request()->query()) }}" class="btn btn-danger">
                        <i class="fas fa-file-pdf"></i> Export PDF
                    </a>
                </div>

                <!-- Statistik -->
                <div class="row mb-4">
                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-body">
                                <h5 class="card-title">Total Kasus</h5>
                                <h3 class="text-primary">{{ $totalKasus ?? 0 }}</h3>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-body">
                                <h5 class="card-title">Total Kecamatan</h5>
                                <h3 class="text-success">{{ $totalKecamatan ?? 0 }}</h3>
                            </div>
                        </div>
                    </div>
                </div>

                @if ($dataKesehatan->isEmpty())
                    <div class="alert alert-info">
                        Belum ada data kesehatan. <a href="{{ route('data-kesehatan.create') }}">Tambah data baru</a>
                    </div>
                @else
                    <div class="alert alert-info">
                        <strong>Total: {{ $dataKesehatan->count() }} data</strong>
                    </div>
                    <div class="card">
                        <div class="card-body">
                            <table class="table table-hover">
                                <thead class="table-light">
                                    <tr>
                                        <th>No</th>
                                        <th>Nama Penyakit</th>
                                        <th>Jumlah Kasus</th>
                                        <th>Tahun</th>
                                        <th>Kecamatan</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($dataKesehatan as $data)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td>{{ $data->nama_penyakit }}</td>
                                            <td><span class="badge bg-danger">{{ $data->jumlah_kasus }}</span></td>
                                            <td>{{ $data->tahun }}</td>
                                            <td>{{ $data->kecamatan }}</td>
                                            <td>
                                                <a href="{{ route('data-kesehatan.edit', $data->id) }}"
                                                    class="btn btn-sm btn-warning">
                                                    <i class="fas fa-edit"></i> Edit
                                                </a>
                                                <form action="{{ route('data-kesehatan.destroy', $data->id) }}"
                                                    method="POST" style="display:inline;">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-danger"
                                                        onclick="return confirm('Yakin hapus?')">
                                                        <i class="fas fa-trash"></i> Hapus
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Pagination -->
                    <div class="d-flex justify-content-center mt-4">
                        {{ $dataKesehatan->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection
