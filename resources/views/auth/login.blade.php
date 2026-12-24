
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin</title>

    <link rel="icon" type="image/png" href="{{ asset('images/logo-smkn-4-bojonegoro-removebg-preview.png') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-5">

            <div class="card border-0 shadow rounded-4">
                <div class="card-body p-4">

                    <div class="text-center mb-3">
                        <img src="{{ asset('images/logo-smkn-4-bojonegoro-removebg-preview.png') }}"
                            width="110" alt="Logo Sekolah">
                    </div>

                    <h3 class="text-primary fw-bold text-center mb-4">
                        Login Admin
                    </h3>

                    @if(session('error'))
                        <div class="alert alert-danger">
                            {{ session('error') }}
                        </div>
                    @endif

                    @if($errors->any())
                        <div class="alert alert-danger">
                            Periksa kembali username dan password.
                        </div>
                    @endif

                    <form action="{{ route('login.proses') }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Username</label>
                            <input type="text" name="username"
                                class="form-control"
                                placeholder="Masukkan Username" required>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-semibold">Password</label>
                            <input type="password" name="password"
                                class="form-control"
                                placeholder="Masukkan Password" required>
                        </div>

                        <button type="submit" class="btn btn-primary w-100">
                            Login
                        </button>
                    </form>

                    <p class="text-center text-muted small mt-4 mb-0">
                        Sistem Informasi Data Siswa<br>
                        SMK Negeri 4 Bojonegoro
                    </p>

                </div>
            </div>

        </div>
    </div>
</div>

</body>
</html>
