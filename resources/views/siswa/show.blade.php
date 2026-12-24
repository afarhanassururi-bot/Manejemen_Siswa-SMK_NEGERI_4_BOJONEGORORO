
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Data Siswa SMK NEGERI 4 BOJONEGORO</title>
     <!-- Logo Tab Browser (Favicon) -->
    <link rel="icon" href="{{ asset('images/logo-smkn-4-bojonegoro-removebg-preview.png') }}" type="image/png">
    

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

   
</head>

<body class="bg-light">

<div class="container py-5">

    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-7">

            <div class="card border-0 shadow-sm rounded-4">

                <div class="card-body p-4 p-md-5">

                    <!-- Logo Sekolah -->
                    <div class="text-center mb-3">
                        <img src="{{ asset('images/logo-smkn-4-bojonegoro-removebg-preview.png') }}"
                            alt="Logo SMK Negeri 4 Bojonegoro"
                            width="110"
                            class="img-fluid">
                    </div>

                    <h2 class="text-primary fw-bold mb-4 text-center">
                        Detail Data Siswa
                    </h2>


                    <div class="bg-light rounded-3 p-3 mb-3 border-start border-primary border-4">
                        <label class="text-secondary fw-semibold small">
                            Nama Lengkap
                        </label>
                        <p class="mb-0 fw-semibold text-dark">
                            {{ $siswa->nama }}
                        </p>
                    </div>

                    <div class="bg-light rounded-3 p-3 mb-3 border-start border-primary border-4">
                        <label class="text-secondary fw-semibold small">
                            Kelas
                        </label>
                        <p class="mb-0 fw-semibold text-dark">
                            {{ $siswa->kelas }}
                        </p>
                    </div>

                    <div class="bg-light rounded-3 p-3 mb-3 border-start border-primary border-4">
                        <label class="text-secondary fw-semibold small">
                            Jenis Kelamin
                        </label>
                        <p class="mb-0 fw-semibold text-dark">
                            {{ $siswa->jenis_kelamin }}
                        </p>
                    </div>

                    <div class="bg-light rounded-3 p-3 mb-3 border-start border-primary border-4">
                        <label class="text-secondary fw-semibold small">
                            Tempat Lahir
                        </label>
                        <p class="mb-0 fw-semibold text-dark">
                            {{ $siswa->tempat_lahir }}
                        </p>
                    </div>

                    <div class="bg-light rounded-3 p-3 mb-3 border-start border-primary border-4">
                        <label class="text-secondary fw-semibold small">
                            Tanggal Lahir
                        </label>
                        <p class="mb-0 fw-semibold text-dark">
                            {{ $siswa->tanggal_lahir }}
                        </p>
                    </div>

                    <div class="bg-light rounded-3 p-3 mb-3 border-start border-primary border-4">
                        <label class="text-secondary fw-semibold small">
                            Nomor Telpon
                        </label>
                        <p class="mb-0 fw-semibold text-dark">
                            {{ $siswa->alamat }}
                        </p>
                    </div>

                    <div class="bg-light rounded-3 p-3 mb-3 border-start border-primary border-4">
                        <label class="text-secondary fw-semibold small">
                           Alamat
                        </label>
                        <p class="mb-0 fw-semibold text-dark">
                            {{ $siswa->no_telepon }}
                        </p>
                    </div>

                    <div class="bg-light rounded-3 p-3 mb-4 border-start border-primary border-4">
                        <label class="text-secondary fw-semibold small">
                            Email
                        </label>
                        <p class="mb-0 fw-semibold text-dark">
                            {{ $siswa->email }}
                        </p>
                    </div>

                    <div class="d-flex flex-wrap gap-2">

                        <a href="{{ route('siswa.edit', $siswa->id) }}"
                            class="btn btn-warning px-4">
                            Edit
                        </a>

                        <a href="{{ route('siswa.index') }}"
                            class="btn btn-primary px-4">
                            Kembali
                        </a>

                    </div>
                </div>
            </div>

        </div>
    </div>

</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
