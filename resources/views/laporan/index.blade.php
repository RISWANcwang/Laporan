@extends('layouts.app')

@section('title', 'Daftar Laporan')

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h2>Daftar Laporan</h2>
                    <a href="{{ route('laporan.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus"></i> Tambah Laporan
                    </a>
                </div>

                <!-- Form Search & Filter -->
                <div class="card mb-4">
                    <div class="card-body">
                        <form method="GET" action="{{ route('laporan.index') }}">
                            <div class="row g-3">
                                <div class="col-md-4">
                                    <label class="form-label">Cari Judul/Kategori</label>
                                    <input type="text" name="search" class="form-control"
                                        placeholder="Masukkan judul atau kategori" value="{{ request('search') }}">
                                </div>

                                <div class="col-md-2">
                                    <label class="form-label">Kategori</label>
                                    <select name="kategori" class="form-select">
                                        <option value="">-- Semua --</option>
                                        @foreach ($kategoris as $kat)
                                            <option value="{{ $kat }}"
                                                {{ request('kategori') === $kat ? 'selected' : '' }}>
                                                {{ $kat }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="col-md-2">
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
                                    <label class="form-label">Status</label>
                                    <select name="status" class="form-select">
                                        <option value="">-- Semua --</option>
                                        <option value="draft" {{ request('status') === 'draft' ? 'selected' : '' }}>Draft
                                        </option>
                                        <option value="published"
                                            {{ request('status') === 'published' ? 'selected' : '' }}>Terbit</option>
                                    </select>
                                </div>

                                <div class="col-md-2">
                                    <label class="form-label">&nbsp;</label>
                                    <div class="d-flex gap-2">
                                        <button type="submit" class="btn btn-primary w-100">
                                            <i class="fas fa-search"></i> Cari
                                        </button>
                                        <a href="{{ route('laporan.index') }}" class="btn btn-secondary">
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
                    <a href="{{ route('laporan.export.excel', request()->query()) }}" class="btn btn-success">
                        <i class="fas fa-file-excel"></i> Export Excel
                    </a>
                    <a href="{{ route('laporan.export.pdf', request()->query()) }}" class="btn btn-danger">
                        <i class="fas fa-file-pdf"></i> Export PDF
                    </a>
                </div>

                @if ($laporans->isEmpty())
                    <div class="alert alert-info">
                        Belum ada laporan. <a href="{{ route('laporan.create') }}">Buat laporan baru</a>
                    </div>
                @else
                    <div class="alert alert-info">
                        <strong>Total: {{ $laporans->count() }} laporan</strong>
                    </div>
                    <div class="card">
                        <div class="card-body">
                            <table class="table table-hover">
                                <thead class="table-light">
                                    <tr>
                                        <th>No</th>
                                        <th>Judul</th>
                                        <th>Kategori</th>
                                        <th>Tahun</th>
                                        <th>Status</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($laporans as $laporan)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td>{{ $laporan->judul }}</td>
                                            <td>{{ $laporan->kategori }}</td>
                                            <td>{{ $laporan->tahun }}</td>
                                            <td>
                                                @if ($laporan->status === 'published')
                                                    <span class="badge bg-success">Terbit</span>
                                                @else
                                                    <span class="badge bg-warning">Draft</span>
                                                @endif
                                            </td>
                                            <td>
                                                <a href="{{ route('laporan.edit', $laporan->id) }}"
                                                    class="btn btn-sm btn-warning">
                                                    <i class="fas fa-edit"></i> Edit
                                                </a>
                                                <form action="{{ route('laporan.destroy', $laporan->id) }}" method="POST"
                                                    style="display:inline;">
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
                        {{ $laporans->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection
