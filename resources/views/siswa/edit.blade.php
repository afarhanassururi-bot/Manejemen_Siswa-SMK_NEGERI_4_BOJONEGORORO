
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Data Siswa SMK NEGERI 4 BOJONEGORO</title>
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

                    

                    <h2 class="text-primary fw-bold mb-4 text-center">
                        Edit Data Siswa
                    </h2>
                    <!-- Logo Sekolah -->
                    <div class="text-center mb-3">
                        <img src="{{ asset('images/logo-smkn-4-bojonegoro-removebg-preview.png') }}"
                            alt="Logo SMK Negeri 4 Bojonegoro"
                            width="110"
                            class="img-fluid">
                    </div>

                    <form action="{{ route('siswa.update', $siswa->id) }}" method="POST">

                        @csrf
                        @method('PUT')

                        @if ($errors->any())
                            <div class="alert alert-danger">
                                <ul class="mb-0">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Nomor Induk (NIS)</label>
                            <input type="text" name="nis"
                                class="form-control"
                                value="{{ old('nis', $siswa->nis) }}" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Nama Lengkap</label>
                            <input type="text" name="nama"
                                class="form-control"
                                value="{{ old('nama', $siswa->nama) }}" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Kelas</label>
                            <input type="text" name="kelas"
                                class="form-control"
                                placeholder="Masukkan Kelas"
                                value="{{ old('kelas', $siswa->kelas) }}" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Jenis Kelamin</label>
                            <select name="jenis_kelamin" class="form-select" required>
                                <option value="">Pilih Jenis Kelamin</option>

                                <option value="Laki-laki"
                                    {{ old('jenis_kelamin', $siswa->jenis_kelamin) == 'Laki-laki' ? 'selected' : '' }}>
                                    Laki-laki
                                </option>

                                <option value="Perempuan"
                                    {{ old('jenis_kelamin', $siswa->jenis_kelamin) == 'Perempuan' ? 'selected' : '' }}>
                                    Perempuan
                                </option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Tempat Lahir</label>
                            <input type="text" name="tempat_lahir"
                                class="form-control"
                                value="{{ old('tempat_lahir', $siswa->tempat_lahir) }}" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Tanggal Lahir</label>
                            <input type="date" name="tanggal_lahir"
                                class="form-control"
                                value="{{ old('tanggal_lahir', $siswa->tanggal_lahir) }}" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Alamat Lengkap</label>
                            <textarea name="alamat"
                                class="form-control"
                                rows="4"
                                required>{{ old('no_telepon', $siswa->alamat) }}</textarea>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Nomor Telepon</label>
                            <input type="text" name="no_telepon"
                                class="form-control"
                                value="{{ old('alamat', $siswa->no_telepon) }}" required>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-semibold">Email</label>
                            <input type="email" name="email"
                                class="form-control"
                                value="{{ old('email', $siswa->email) }}" required>
                        </div>
                    
                        <div class="d-flex flex-wrap gap-2">
                            <button type="submit" class="btn btn-primary px-4">
                                Update Data
                            </button>
                                
                            <a href="{{ route('siswa.index') }}" class="btn btn-secondary px-4">
                                Kembali
                            </a>
                        </div>

                    </form>

                </div>
            </div>

        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
