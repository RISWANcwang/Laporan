<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Data Laporan</title>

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


        .table-card {

            background: white;
            padding: 20px;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);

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


                <a class="nav-link" href="/">
                    Beranda
                </a>


                <a class="nav-link active" href="/laporan">
                    Laporan
                </a>


                <a class="nav-link" href="/data-kesehatan">
                    Data Kesehatan
                </a>


                <a class="nav-link" href="/kontak">
                    Kontak
                </a>


                <a class="nav-link" href="/profil">
                    Profil
                </a>


            </div>


        </div>

    </nav>





    <!-- Hero -->

    <section class="hero">

        <div class="container">


            <h1>
                Laporan Kesehatan
            </h1>


            <p>
                Data laporan kegiatan dan pelayanan kesehatan
            </p>


        </div>


    </section>







    <!-- Tabel Laporan -->


    <div class="container my-5">


        <div class="table-card">



            <div class="d-flex justify-content-between mb-3">


                <h3>
                    Daftar Laporan
                </h3>



                <a href="/laporan/create" class="btn btn-success">

                    + Tambah Laporan

                </a>


            </div>





            <table class="table table-bordered table-striped">


                <thead class="table-primary">


                    <tr>

                        <th>No</th>

                        <th>Judul Laporan</th>

                        <th>Kategori</th>

                        <th>Tahun</th>

                        <th>Status</th>

                        <th>Aksi</th>

                    </tr>


                </thead>





                <tbody>


                    @foreach ($laporans as $index => $laporan)
                        <tr>


                            <td>
                                {{ $index + 1 }}
                            </td>



                            <td>
                                {{ $laporan->judul }}
                            </td>



                            <td>
                                {{ $laporan->kategori }}
                            </td>



                            <td>
                                {{ $laporan->tahun }}
                            </td>



                            <td>


                                <span class="badge bg-success">

                                    {{ $laporan->status }}

                                </span>


                            </td>





                            <td>



                                <!-- Edit -->

                                <a href="/laporan/{{ $laporan->id }}/edit" class="btn btn-warning btn-sm">


                                    Edit


                                </a>







                                <!-- Hapus -->


                                <form action="/laporan/{{ $laporan->id }}" method="POST" style="display:inline;">



                                    @csrf

                                    @method('DELETE')



                                    <button type="submit" class="btn btn-danger btn-sm"
                                        onclick="return confirm('Yakin ingin menghapus data ini?')">


                                        Hapus


                                    </button>



                                </form>




                            </td>



                        </tr>
                    @endforeach




                </tbody>



            </table>




        </div>


    </div>






    <footer class="text-center">


        © 2026 Sistem Laporan Dinas Kesehatan


    </footer>




</body>


</html>
