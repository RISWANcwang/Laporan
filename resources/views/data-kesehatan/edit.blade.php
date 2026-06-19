@extends('layouts.app')

@section('title', 'Edit Data Kesehatan')

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">
                        <h5>Form Edit Data Kesehatan</h5>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('data-kesehatan.update', $data->id) }}" method="POST">
                            @csrf
                            @method('PUT')

                            <div class="mb-3">
                                <label for="nama_penyakit" class="form-label">Nama Penyakit</label>
                                <input type="text" class="form-control @error('nama_penyakit') is-invalid @enderror"
                                    id="nama_penyakit" name="nama_penyakit" placeholder="Masukkan nama penyakit"
                                    value="{{ old('nama_penyakit', $data->nama_penyakit) }}" required>
                                @error('nama_penyakit')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="jumlah_kasus" class="form-label">Jumlah Kasus</label>
                                <input type="number" class="form-control @error('jumlah_kasus') is-invalid @enderror"
                                    id="jumlah_kasus" name="jumlah_kasus" placeholder="Masukkan jumlah kasus"
                                    value="{{ old('jumlah_kasus', $data->jumlah_kasus) }}" required>
                                @error('jumlah_kasus')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="tahun" class="form-label">Tahun</label>
                                <input type="number" class="form-control @error('tahun') is-invalid @enderror"
                                    id="tahun" name="tahun" placeholder="2026"
                                    value="{{ old('tahun', $data->tahun) }}" required>
                                @error('tahun')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="kecamatan" class="form-label">Kecamatan</label>
                                <input type="text" class="form-control @error('kecamatan') is-invalid @enderror"
                                    id="kecamatan" name="kecamatan" placeholder="Masukkan nama kecamatan"
                                    value="{{ old('kecamatan', $data->kecamatan) }}" required>
                                @error('kecamatan')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="d-flex gap-2">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-save"></i> Perbarui
                                </button>
                                <a href="{{ route('data-kesehatan.index') }}" class="btn btn-secondary">
                                    <i class="fas fa-arrow-left"></i> Kembali
                                </a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

</div>

</div>

</body>

</html>
