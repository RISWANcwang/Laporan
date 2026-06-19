<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Laporan Dinas Kesehatan</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background: #f8fafc;
        }

        /* Navbar */
        .navbar {
            background: #0f172a;
        }

        .navbar-brand,
        .nav-link {
            color: white !important;
        }

        /* Hero */
        .hero-section {
            background: linear-gradient(rgba(15, 23, 42, 0.8),
                    rgba(15, 23, 42, 0.8)),
                url('https://images.unsplash.com/photo-1576091160550-2173dba999ef');
            background-size: cover;
            background-position: center;
            color: white;
            padding: 120px 0;
        }

        .hero-title {
            font-size: 55px;
            font-weight: bold;
        }

        .hero-title span {
            color: #38bdf8;
        }

        .badge-custom {
            background: #38bdf8;
            padding: 8px 15px;
            border-radius: 20px;
            font-size: 14px;
        }

        /* Statistik */
        .stats-section {
            margin-top: -50px;
            padding-bottom: 50px;
        }

        .stat-box {
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            transition: .3s;
        }

        .stat-box:hover {
            transform: translateY(-5px);
        }

        .stat-box h2 {
            color: #0f172a;
            font-weight: bold;
        }

        /* Layanan */
        .service-card {
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
            transition: .3s;
            height: 100%;
        }

        .service-card:hover {
            transform: translateY(-5px);
        }

        .service-card i {
            font-size: 45px;
            color: #0ea5e9;
            margin-bottom: 15px;
        }

        /* Footer */
        footer {
            background: #0f172a;
            color: white;
            padding: 25px;
            margin-top: 50px;
        }
    </style>
</head>

<body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg">
        <div class="container">
            <a class="navbar-brand fw-bold" href="#">
                <i class="fa-solid fa-hospital me-2"></i>
                Dinas Kesehatan
            </a>

            <button class="navbar-toggler bg-light" type="button" data-bs-toggle="collapse"
                data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="#">Beranda</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="laporan">Laporan</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="data-kesehatan">Data Kesehatan</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="/kontak">Kontak</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="/profil">Profil</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero -->
    <section class="hero-section">
        <div class="container">
            <div class="row align-items-center">

                <div class="col-lg-6">
                    <span class="badge-custom">
                        Sistem Informasi Kesehatan
                    </span>

                    <h1 class="hero-title mt-3">
                        Laporan &
                        <span>Informasi Kesehatan</span>
                    </h1>

                    <p class="lead mt-3">
                        Menyediakan informasi, laporan kesehatan,
                        data pelayanan masyarakat, dan program kerja
                        Dinas Kesehatan secara cepat dan transparan.
                    </p>

                    <a href="#" class="btn btn-info btn-lg mt-3">
                        Lihat Laporan
                    </a>
                </div>

                <div class="col-lg-6 text-center">
                    <img src="https://cdn-icons-png.flaticon.com/512/3774/3774299.png" width="350" class="img-fluid">
                </div>

            </div>
        </div>
    </section>

    <!-- Statistik -->
    <section class="stats-section">
        <div class="container">
            <div class="row g-4">

                <div class="col-md-3">
                    <div class="stat-box text-center">
                        <h2>32</h2>
                        <p>Puskesmas</p>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="stat-box text-center">
                        <h2>15</h2>
                        <p>Rumah Sakit</p>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="stat-box text-center">
                        <h2>156</h2>
                        <p>Program Kesehatan</p>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="stat-box text-center">
                        <h2>87</h2>
                        <p>Laporan Publikasi</p>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- Layanan -->
    <section class="py-5">
        <div class="container">

            <h2 class="text-center mb-5 fw-bold">
                Layanan Utama
            </h2>

            <div class="row g-4">

                <div class="col-md-4">
                    <div class="service-card text-center">
                        <i class="fa-solid fa-file-medical"></i>
                        <h4>Laporan Kesehatan</h4>
                        <p>
                            Mengelola laporan kesehatan daerah
                            secara digital dan terintegrasi.
                        </p>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="service-card text-center">
                        <i class="fa-solid fa-chart-line"></i>
                        <h4>Statistik Kesehatan</h4>
                        <p>
                            Menampilkan data kesehatan masyarakat
                            secara realtime.
                        </p>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="service-card text-center">
                        <i class="fa-solid fa-hospital-user"></i>
                        <h4>Pelayanan Masyarakat</h4>
                        <p>
                            Informasi pelayanan kesehatan untuk
                            masyarakat luas.
                        </p>
                    </div>
                </div>

            </div>

        </div>
    </section>

    <!-- Footer -->
    <footer class="text-center">
        <p class="mb-0">
            © 2026 Sistem Laporan Dinas Kesehatan
        </p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>
