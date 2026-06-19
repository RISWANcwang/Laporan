@extends('layouts.app')

@section('title', 'Dashboard Admin')

@section('content')
    <div class="container-fluid">
        <div class="row mb-4">
            <div class="col-md-12">
                <h2>Dashboard Admin</h2>
                <p class="text-muted">Selamat datang di Admin Dashboard Dinas Kesehatan</p>
            </div>
        </div>

        <!-- Statistik Cards -->
        <div class="row">
            <div class="col-md-4">
                <div class="card border-left-primary">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="text-muted mb-2">Total Laporan</h6>
                                <h3 class="text-primary">{{ $totalLaporan }}</h3>
                            </div>
                            <div style="font-size: 2.5rem; color: #3498db; opacity: 0.3;">
                                <i class="fas fa-file-alt"></i>
                            </div>
                        </div>
                    </div>
                    <div class="card-footer bg-transparent border-top">
                        <a href="{{ route('laporan.index') }}" class="text-primary text-decoration-none">
                            <i class="fas fa-arrow-right"></i> Lihat Laporan
                        </a>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card border-left-success">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="text-muted mb-2">Total Data Kesehatan</h6>
                                <h3 class="text-success">{{ $totalDataKesehatan }}</h3>
                            </div>
                            <div style="font-size: 2.5rem; color: #27ae60; opacity: 0.3;">
                                <i class="fas fa-heartbeat"></i>
                            </div>
                        </div>
                    </div>
                    <div class="card-footer bg-transparent border-top">
                        <a href="{{ route('data-kesehatan.index') }}" class="text-success text-decoration-none">
                            <i class="fas fa-arrow-right"></i> Lihat Data
                        </a>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card border-left-info">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="text-muted mb-2">User Terdaftar</h6>
                                <h3 class="text-info">1</h3>
                            </div>
                            <div style="font-size: 2.5rem; color: #3498db; opacity: 0.3;">
                                <i class="fas fa-users"></i>
                            </div>
                        </div>
                    </div>
                    <div class="card-footer bg-transparent border-top">
                        <span class="text-muted">Admin aktif</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="row mt-4">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">Aksi Cepat</h5>
                    </div>
                    <div class="card-body">
                        <a href="{{ route('laporan.create') }}" class="btn btn-primary me-2">
                            <i class="fas fa-plus"></i> Tambah Laporan
                        </a>
                        <a href="{{ route('data-kesehatan.create') }}" class="btn btn-success me-2">
                            <i class="fas fa-plus"></i> Tambah Data Kesehatan
                        </a>
                        <a href="{{ route('laporan.index') }}" class="btn btn-outline-primary me-2">
                            <i class="fas fa-list"></i> Lihat Semua Laporan
                        </a>
                        <a href="{{ route('data-kesehatan.index') }}" class="btn btn-outline-success">
                            <i class="fas fa-list"></i> Lihat Semua Data
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Charts -->
        <div class="row mt-4">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">Laporan per Kategori</h5>
                    </div>
                    <div class="card-body">
                        <canvas id="chartLaporanKategori"></canvas>
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">Laporan per Tahun</h5>
                    </div>
                    <div class="card-body">
                        <canvas id="chartLaporanTahun"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <div class="row mt-4">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">Top 10 Penyakit berdasarkan Jumlah Kasus</h5>
                    </div>
                    <div class="card-body">
                        <canvas id="chartDataPenyakit" style="max-height: 300px;"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <div class="row mt-4">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">Kasus per Kecamatan</h5>
                    </div>
                    <div class="card-body">
                        <canvas id="chartDataKecamatan" style="max-height: 300px;"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Chart.js Library -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script>
        // Chart 1: Laporan per Kategori
        const chartLaporanKategoriData = {!! $chartLaporanKategori !!};
        const ctx1 = document.getElementById('chartLaporanKategori').getContext('2d');
        new Chart(ctx1, {
            type: 'doughnut',
            data: {
                labels: chartLaporanKategoriData.labels,
                datasets: [{
                    data: chartLaporanKategoriData.data,
                    backgroundColor: [
                        '#3498db',
                        '#e74c3c',
                        '#2ecc71',
                        '#f39c12',
                        '#9b59b6',
                        '#1abc9c'
                    ],
                    borderColor: '#fff',
                    borderWidth: 2
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'bottom'
                    }
                }
            }
        });

        // Chart 2: Laporan per Tahun
        const chartLaporanTahunData = {!! $chartLaporanTahun !!};
        const ctx2 = document.getElementById('chartLaporanTahun').getContext('2d');
        new Chart(ctx2, {
            type: 'line',
            data: {
                labels: chartLaporanTahunData.labels,
                datasets: [{
                    label: 'Jumlah Laporan',
                    data: chartLaporanTahunData.data,
                    borderColor: '#3498db',
                    backgroundColor: 'rgba(52, 152, 219, 0.1)',
                    tension: 0.4,
                    fill: true,
                    pointRadius: 5,
                    pointBackgroundColor: '#3498db',
                    pointBorderColor: '#fff',
                    pointBorderWidth: 2
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        display: true
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });

        // Chart 3: Top 10 Penyakit
        const chartDataPenyakitData = {!! $chartDataPenyakit !!};
        const ctx3 = document.getElementById('chartDataPenyakit').getContext('2d');
        new Chart(ctx3, {
            type: 'bar',
            data: {
                labels: chartDataPenyakitData.labels,
                datasets: [{
                    label: 'Jumlah Kasus',
                    data: chartDataPenyakitData.data,
                    backgroundColor: '#e74c3c',
                    borderColor: '#c0392b',
                    borderWidth: 1
                }]
            },
            options: {
                indexAxis: 'y',
                responsive: true,
                plugins: {
                    legend: {
                        display: false
                    }
                },
                scales: {
                    x: {
                        beginAtZero: true
                    }
                }
            }
        });

        // Chart 4: Kasus per Kecamatan
        const chartDataKecamatanData = {!! $chartDataKecamatan !!};
        const ctx4 = document.getElementById('chartDataKecamatan').getContext('2d');
        new Chart(ctx4, {
            type: 'bar',
            data: {
                labels: chartDataKecamatanData.labels,
                datasets: [{
                    label: 'Jumlah Kasus',
                    data: chartDataKecamatanData.data,
                    backgroundColor: '#2ecc71',
                    borderColor: '#27ae60',
                    borderWidth: 1
                }]
            },
            options: {
                indexAxis: 'y',
                responsive: true,
                plugins: {
                    legend: {
                        display: false
                    }
                },
                scales: {
                    x: {
                        beginAtZero: true
                    }
                }
            }
        });
    </script>

    <style>
        .border-left-primary {
            border-left: 4px solid #3498db !important;
        }

        .border-left-success {
            border-left: 4px solid #27ae60 !important;
        }

        .border-left-info {
            border-left: 4px solid #3498db !important;
        }
    </style>
@endsection
