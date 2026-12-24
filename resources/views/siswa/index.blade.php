
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Siswa </title>
    <link rel="icon" href="{{ asset('images/logo-smkn-4-bojonegoro-removebg-preview.png') }}" type="image/png">
   
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container py-5">
    
    

    <!-- Judul Halaman -->
    <h2 class="text-primary fw-bold mb-4 text-center">
        WELCOME TO  MANEJEMEN DATA SISWA SMK NEGERI 4 BOJONEGORO
    </h2>
    <!-- Logo Sekolah -->
                    <div class="text-center mb-3">
                        <img src="{{ asset('images/logo-smkn-4-bojonegoro-removebg-preview.png') }}"
                            alt="Logo SMK Negeri 4 Bojonegoro"
                            width="390"
                            class="img-fluid">
                    </div>
<h2 class="text-primary fw-bold mb-4 text-center">
        Data Siswa 
    </h2>
    <!-- Notifikasi -->
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Tombol Tambah, Logout dan Pencarian -->
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">

        <!-- Tombol Tambah dan Logout -->
        <div class="d-flex flex-wrap gap-2">

            <a href="{{ route('siswa.create') }}" class="btn btn-primary px-4">
                + Tambah Siswa
            </a>

            
        </div>

        <!-- Pencarian -->
        <form action="{{ route('siswa.index') }}" method="GET" class="d-flex flex-wrap gap-2">

            <input type="text" name="search"
                class="form-control"
                style="width: 300px;"
                placeholder="Cari nama atau NIS"
                value="{{ request('search') }}">

            <button type="submit" class="btn btn-primary">
                Cari
            </button>

            
        </form>

    </div>

    <!-- Tabel Data Siswa -->
    <div class="card border-0 shadow-sm rounded-3">

        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-bordered table-hover align-middle mb-0">

                    <thead class="table-primary">
                        <tr>
                            <th>NIS</th>
                            <th>nama</th>
                            <th>Kelas</th>
                            <th>jenis kelamin</th>
                            <th width="250">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($siswa as $data)

                        <tr>
                            <td>{{ $data->nis }}</td>

                            <td>{{ $data->nama }}</td>

                            <td>{{ $data->kelas }}</td>

                            <td>{{ $data->jenis_kelamin }}</td>
                            

                            <td>

                                <a href="{{ route('siswa.show', $data->id) }}"
                                    class="btn btn-info btn-sm text-white">
                                    Detail
                                </a>

                                <a href="{{ route('siswa.edit', $data->id) }}"
                                    class="btn btn-warning btn-sm">
                                    Edit
                                </a>

                                <form action="{{ route('siswa.destroy', $data->id) }}"
                                    method="POST" class="d-inline">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                        class="btn btn-danger btn-sm"
                                        onclick="return confirm('Yakin ingin menghapus data ini?')">
                                        Hapus
                                    </button>

                                </form>

                            </td>
                        </tr>

                        @empty

                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">
                                Data siswa tidak ditemukan.
                            </td>
                        </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>
    </div>

</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
