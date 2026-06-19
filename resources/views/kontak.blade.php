```php
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kontak Dinas Kesehatan</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <style>
        body {
            background: #f1f5f9;
            font-family: 'Segoe UI', sans-serif;
        }

        .navbar {
            background: #0f172a;
        }

        .navbar-brand,
        .nav-link {
            color: white !important;
        }

        .hero {
            background: linear-gradient(rgba(15, 23, 42, .85),
                    rgba(15, 23, 42, .85)),
                url('https://images.unsplash.com/photo-1584515933487-779824d29309');
            background-size: cover;
            background-position: center;
            color: white;
            text-align: center;
            padding: 100px 0;
        }

        .hero h1 {
            font-size: 50px;
            font-weight: bold;
        }

        .contact-card {
            background: white;
            border-radius: 20px;
            padding: 30px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, .08);
            height: 100%;
        }

        .contact-card i {
            font-size: 35px;
            color: #2563eb;
            margin-bottom: 15px;
        }

        .form-card {
            background: white;
            border-radius: 20px;
            padding: 35px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, .08);
        }

        .btn-send {
            background: #2563eb;
            color: white;
            border: none;
        }

        .btn-send:hover {
            background: #1d4ed8;
            color: white;
        }

        footer {
            background: #0f172a;
            color: white;
            padding: 25px;
            margin-top: 50px;
        }
    </style>
</head>

<body>

    <nav class="navbar navbar-expand-lg">
        <div class="container">

            <a class="navbar-brand fw-bold" href="/">
                <i class="fa-solid fa-hospital me-2"></i>
                Dinas Kesehatan
            </a>

            <div class="navbar-nav ms-auto">
                <a class="nav-link" href="/">Beranda</a>
                <a class="nav-link" href="/laporan">Laporan</a>
                <a class="nav-link" href="/data-kesehatan">Data Kesehatan</a>
                <a class="nav-link active" href="/kontak">Kontak</a>
                <a class="nav-link" href="/profil">Profil</a>
            </div>

        </div>
    </nav>

    <section class="hero">
        <div class="container">
            <h1>Hubungi Kami</h1>
            <p class="lead">
                Dinas Kesehatan siap menerima informasi, saran,
                dan pengaduan dari masyarakat.
            </p>
        </div>
    </section>

    <div class="container my-5">

        <div class="row g-4">

            <div class="col-md-4">
                <div class="contact-card text-center">
                    <i class="fa-solid fa-location-dot"></i>
                    <h4>Alamat</h4>
                    <p>
                        Jl. Kesehatan No. 01<br>
                        Kota Ambon, Maluku
                    </p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="contact-card text-center">
                    <i class="fa-solid fa-phone"></i>
                    <h4>Telepon</h4>
                    <p>
                        (0911) 123456<br>
                        0812-3456-7890
                    </p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="contact-card text-center">
                    <i class="fa-solid fa-envelope"></i>
                    <h4>Email</h4>
                    <p>
                        dinkes@ambon.go.id<br>
                        info@dinkes.go.id
                    </p>
                </div>
            </div>

        </div>

        <div class="row mt-5">

            <div class="col-lg-8">

                <div class="form-card">

                    <h3 class="mb-4">
                        Form Kritik & Saran
                    </h3>

                    <form>

                        <div class="mb-3">
                            <label>Nama Lengkap</label>
                            <input type="text" class="form-control">
                        </div>

                        <div class="mb-3">
                            <label>Email</label>
                            <input type="email" class="form-control">
                        </div>

                        <div class="mb-3">
                            <label>Pesan</label>
                            <textarea class="form-control" rows="5"></textarea>
                        </div>

                        <button type="submit" class="btn btn-send">
                            Kirim Pesan
                        </button>

                    </form>

                </div>

            </div>

            <div class="col-lg-4">

                <div class="contact-card">

                    <h4>Jam Operasional</h4>
                    <hr>

                    <p>
                        Senin - Jumat
                    </p>

                    <h5>
                        08.00 - 16.00 WIT
                    </h5>

                    <hr>

                    <h4>Layanan</h4>

                    <ul>
                        <li>Informasi Kesehatan</li>
                        <li>Pengaduan Masyarakat</li>
                        <li>Konsultasi Program</li>
                        <li>Layanan Administrasi</li>
                    </ul>

                </div>

            </div>

        </div>

    </div>

    <footer class="text-center">
        © 2026 Sistem Informasi Dinas Kesehatan
    </footer>

</body>

</html>
```
