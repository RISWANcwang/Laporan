<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Kesehatan</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f8fafc;
            font-family: 'Segoe UI', sans-serif;
        }

        .hero {
            background: #0f172a;
            color: white;
            padding: 80px 0;
            text-align: center;
        }

        .card-data {
            border: none;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            transition: .3s;
        }

        .card-data:hover {
            transform: translateY(-5px);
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

            <a class="navbar-brand" href="/">
                Dinas Kesehatan
            </a>

            <div class="navbar-nav ms-auto">

                <div class="navbar-nav ms-auto">
                    <a class="nav-link" href="/">Beranda</a>
                    <a class="nav-link" href="/laporan">Laporan</a>
                    <a class="nav-link active" href="/data-kesehatan">Data Kesehatan</a>
                    <a class="nav-link" href="/kontak">Kontak</a>
                    <a class="nav-link" href="/profil">Profil</a>
                </div>

            </div>
    </nav>

    <!-- Hero -->
    <section class="hero">
        <div class="container">
            <h1>Data Kesehatan</h1>
            <p>Informasi Statistik Kesehatan Daerah</p>
        </div>
    </section>

    <!-- Statistik -->
    <div class="container my-5">

        <div class="row g-4">

            <div class="col-md-3">
                <div class="card card-data p-4 text-center">
                    <h2>32</h2>
                    <p>Puskesmas</p>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card card-data p-4 text-center">
                    <h2>15</h2>
                    <p>Rumah Sakit</p>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card card-data p-4 text-center">
                    <h2>250</h2>
                    <p>Dokter</p>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card card-data p-4 text-center">
                    <h2>500</h2>
                    <p>Perawat</p>
                </div>
            </div>

        </div>

    </div>

    <!-- Tabel -->
    <div class="container">

        <div class="card shadow">

            <div class="card-header bg-primary text-white">
                Data Kesehatan
            </div>

            <div class="card-body">

                <table class="table table-bordered">

                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Data</th>
                            <th>Jumlah</th>
                        </tr>
                    </thead>

                    <tbody>

                        <tr>
                            <td>1</td>
                            <td>Puskesmas</td>
                            <td>32</td>
                        </tr>

                        <tr>
                            <td>2</td>
                            <td>Rumah Sakit</td>
                            <td>15</td>
                        </tr>

                        <tr>
                            <td>3</td>
                            <td>Dokter</td>
                            <td>250</td>
                        </tr>

                        <tr>
                            <td>4</td>
                            <td>Perawat</td>
                            <td>500</td>
                        </tr>

                    </tbody>

                </table>

            </div>

        </div>

    </div>

    <footer class="text-center">
        © 2026 Sistem Laporan Dinas Kesehatan
    </footer>

</body>

</html>
