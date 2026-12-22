<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Masuk | BPBD</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    @vite(['resources/css/app.css'])
</head>

<body class="login-page">
    <div class="container min-vh-100 d-flex align-items-center py-4">
        <div class="row align-items-center w-100 g-5">
            <div class="col-lg-7 login-intro d-none d-lg-block"><img src="{{ asset('images/logo-bpbd.png') }}"
                    width="80" class="mb-4" alt="BPBD">
                <div class="d-flex gap-3"><i class="bi bi-water fs-1"></i>
                    <div>
                        <h1 class="login-title">
                            Sistem Informasi Pengelompokan Tingkat Dampak Kejadian Banjir di Provinsi Kalimantan Selatan
                        </h1>

                        <p class="login-subtitle">
                            Menggunakan Algoritma K-Means Berbasis Web di BPBD Kota Banjarmasin
                        </p>

                    </div>
                </div>
                <div class="mt-4 p-4 rounded-4" style="background:rgba(255,255,255,.12)"><i
                        class="bi bi-shield-check me-2"></i>Sistem informasi BPBD Kota Banjarmasin</div>
            </div>
            <div class="col-lg-5">
                <div class="login-card card p-4 p-md-5">
                    <h3 class="fw-bold">Selamat datang</h3>
                    <p class="text-muted mb-4">Masuk untuk mengakses dashboard BPBD.</p>
                    @if ($errors->any())
                        <div class="alert alert-danger">{{ $errors->first() }}</div>
                    @endif
                    <form method="POST" action="{{ route('login') }}">@csrf<label
                            class="form-label fw-semibold">Email</label>
                        <div class="input-group mb-3"><span class="input-group-text bg-white"><i
                                    class="bi bi-envelope"></i></span><input type="email" name="email"
                                value="{{ old('email') }}" class="form-control" required autofocus></div><label
                            class="form-label fw-semibold">Password</label>
                        <div class="input-group mb-3"><span class="input-group-text bg-white"><i
                                    class="bi bi-lock"></i></span><input type="password" name="password"
                                class="form-control" required></div>
                        <div class="d-flex justify-content-between align-items-center mb-4"><label
                                class="form-check-label"><input class="form-check-input me-1" type="checkbox"
                                    name="remember"> Ingat saya</label><a href="{{ route('password.request') }}"
                                class="small">Lupa password?</a></div><button class="btn btn-primary w-100 py-2">Login
                            <i class="bi bi-arrow-right ms-1"></i></button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</body>

</html>
