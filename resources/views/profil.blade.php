<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Dinas Kesehatan</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background: #f8fafc;
        }

        .hero {
            background: linear-gradient(rgba(0, 0, 0, .7), rgba(0, 0, 0, .7)),
                url('https://images.unsplash.com/photo-1584515933487-779824d29309');
            background-size: cover;
            background-position: center;
            color: white;
            padding: 100px 0;
            text-align: center;
        }

        .section-title {
            font-weight: bold;
            color: #0f172a;
            margin-bottom: 25px;
        }

        .card-custom {
            border: none;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, .08);
            transition: .3s;
        }

        .card-custom:hover {
            transform: translateY(-5px);
        }

        .icon-box {
            font-size: 45px;
            color: #0ea5e9;
            margin-bottom: 15px;
        }

        footer {
            background: #0f172a;
            color: white;
            padding: 20px;
            margin-top: 50px;
        }
    </style>
</head>

<body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">

            <a class="navbar-brand fw-bold" href="/">
                <i class="fa-solid fa-hospital me-2"></i>
                Dinas Kesehatan
            </a>

            <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#menu">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="navbar-nav ms-auto">
                <a class="nav-link" href="/">Beranda</a>
                <a class="nav-link" href="/laporan">Laporan</a>
                <a class="nav-link" href="/data-kesehatan">Data Kesehatan</a>
                <a class="nav-link" href="/kontak">Kontak</a>
                <a class="nav-link active" href="/profil">Profil</a>
            </div>

        </div>
    </nav>

    <!-- Hero -->
    <section class="hero">

        <div class="container">

            <h1 class="display-4 fw-bold">
                Profil Dinas Kesehatan
            </h1>

            <p class="lead">
                Mewujudkan masyarakat sehat melalui pelayanan kesehatan
                yang berkualitas, transparan, dan berkelanjutan.
            </p>

        </div>

    </section>

    <!-- Tentang -->
    <section class="py-5">

        <div class="container">

            <h2 class="section-title text-center">
                Tentang Kami
            </h2>

            <div class="row align-items-center">

                <div class="col-lg-6">
                    <img src="https://cdn-icons-png.flaticon.com/512/3774/3774299.png" class="img-fluid">
                </div>

                <div class="col-lg-6">

                    <p>
                        Dinas Kesehatan merupakan instansi pemerintah yang
                        bertanggung jawab dalam penyelenggaraan pelayanan
                        kesehatan masyarakat, pengelolaan program kesehatan,
                        serta penyediaan informasi kesehatan yang akurat.
                    </p>

                    <p>
                        Melalui sistem informasi ini, masyarakat dapat
                        mengakses laporan kesehatan, data pelayanan,
                        serta berbagai informasi kesehatan daerah.
                    </p>

                </div>

            </div>

        </div>

    </section>

    <!-- Visi Misi -->
    <section class="py-5 bg-light">

        <div class="container">

            <div class="row">

                <div class="col-md-6 mb-4">

                    <div class="card card-custom p-4 h-100">

                        <div class="text-center">
                            <i class="fa-solid fa-eye icon-box"></i>
                        </div>

                        <h3 class="text-center">
                            Visi
                        </h3>

                        <p class="text-center">
                            Menjadi institusi kesehatan yang profesional,
                            modern, dan terpercaya dalam meningkatkan
                            derajat kesehatan masyarakat.
                        </p>

                    </div>

                </div>

                <div class="col-md-6">

                    <div class="card card-custom p-4 h-100">

                        <div class="text-center">
                            <i class="fa-solid fa-bullseye icon-box"></i>
                        </div>

                        <h3 class="text-center">
                            Misi
                        </h3>

                        <ul>
                            <li>Meningkatkan kualitas pelayanan kesehatan.</li>
                            <li>Mengembangkan sistem informasi kesehatan.</li>
                            <li>Meningkatkan akses layanan kesehatan.</li>
                            <li>Mendorong hidup sehat bagi masyarakat.</li>
                        </ul>

                    </div>

                </div>

            </div>

        </div>

    </section>

    <!-- Struktur Organisasi -->
    <section class="py-5">

        <div class="container">

            <h2 class="section-title text-center">
                Struktur Organisasi
            </h2>

            <div class="row text-center">

                <div class="col-md-4 mb-4">

                    <div class="card card-custom p-4">

                        <i class="fa-solid fa-user-doctor icon-box"></i>

                        <h5>Kepala Dinas</h5>

                        <p>Dr. Ahmad Hidayat</p>

                    </div>

                </div>

                <div class="col-md-4 mb-4">

                    <div class="card card-custom p-4">

                        <i class="fa-solid fa-user-nurse icon-box"></i>

                        <h5>Sekretaris</h5>

                        <p>Siti Rahmawati</p>

                    </div>

                </div>

                <div class="col-md-4 mb-4">

                    <div class="card card-custom p-4">

                        <i class="fa-solid fa-users icon-box"></i>

                        <h5>Bidang Pelayanan</h5>

                        <p>Pelayanan Kesehatan Masyarakat</p>

                    </div>

                </div>

            </div>

        </div>

    </section>

    <!-- Footer -->
    <footer class="text-center">

        <h5>Dinas Kesehatan</h5>

        <p class="mb-0">
            Sistem Informasi Laporan Kesehatan
        </p>

    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>
