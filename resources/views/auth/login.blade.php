<!doctype html>
<html lang="id" data-bs-theme="light" data-bs-theme-radius="1.5">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Masuk Panel Kontrol — {{ $prodi->short_name }}</title>
    <link rel="icon" type="image/png" href="{{ asset('assets/img/logo-prodi-ti.png') }}?v={{ filemtime(public_path('assets/img/logo-prodi-ti.png')) }}">
    <link rel="shortcut icon" type="image/png" href="{{ asset('assets/img/logo-prodi-ti.png') }}?v={{ filemtime(public_path('assets/img/logo-prodi-ti.png')) }}">
    <link rel="apple-touch-icon" href="{{ asset('assets/img/logo-prodi-ti.png') }}?v={{ filemtime(public_path('assets/img/logo-prodi-ti.png')) }}">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Outfit:wght@600;700;800&display=swap" rel="stylesheet">

    <!-- Tabler v1.6.1 CSS & Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/core@1.6.1/dist/css/tabler.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/tabler-icons.min.css">

    <style>
        :root {
            --tblr-primary: #1976D2;
            --tblr-primary-rgb: 25, 118, 210;
            --tblr-font-sans-serif: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
        }
        body {
            font-family: var(--tblr-font-sans-serif);
            background: linear-gradient(135deg, #f8fafd 0%, #eff6ff 100%);
        }
        h1, h2, .brand-title {
            font-family: 'Outfit', 'Inter', sans-serif;
        }
        .card-md {
            border-radius: 14px;
            border: 1px solid rgba(25, 118, 210, 0.12);
            box-shadow: 0 12px 32px rgba(13, 71, 161, 0.08);
        }
        .btn-primary {
            background: linear-gradient(135deg, #0D47A1 0%, #1976D2 60%, #2196f3 100%);
            border: none;
            border-radius: 8px;
            font-weight: 600;
        }
        .btn-primary:hover {
            background: linear-gradient(135deg, #0D47A1 0%, #0D47A1 100%);
        }
        .form-control, .input-group-text {
            border-radius: 8px;
        }
        .badge-accred {
            background-color: rgba(250, 204, 21, 0.18);
            color: #855e00;
            border: 1px solid rgba(250, 204, 21, 0.65);
        }
    </style>
</head>
<body class="d-flex flex-column">
    <div class="page page-center">
        <div class="container container-normal py-4">
            <div class="row align-items-center g-4">
                <div class="col-lg">
                    <div class="container-tight">
                        <div class="text-center mb-4">
                            <a href="{{ route('home') }}" class="navbar-brand navbar-brand-autodark text-decoration-none d-inline-flex align-items-center gap-3">
                                <img src="{{ asset('assets/img/logo-prodi-ti.png') }}" alt="Teknik Informatika UMMI" style="width: 52px; height: 52px; object-fit: contain;">
                                <div class="text-start lh-sm">
                                    <div class="fw-bold fs-2 text-body brand-title" style="letter-spacing: 0.01em;">TEKNIK INFORMATIKA</div>
                                    <div class="text-secondary small">Universitas Muhammadiyah Sukabumi</div>
                                </div>
                            </a>
                        </div>

                        <div class="card card-md">
                            <div class="card-body">
                                <h2 class="h2 text-center mb-1">Masuk ke Panel Kontrol</h2>
                                <p class="text-secondary text-center small mb-4">
                                    Portal Tata Kelola Akademik &amp; Publikasi {{ $prodi->short_name }}
                                </p>

                                @if (session('success'))
                                    <div class="alert alert-success mb-3" role="alert">
                                        <div class="d-flex align-items-center">
                                            <i class="ti ti-check fs-2 me-2"></i>
                                            <div>{{ session('success') }}</div>
                                        </div>
                                    </div>
                                @endif

                                @if ($errors->any())
                                    <div class="alert alert-danger mb-3" role="alert">
                                        <div class="d-flex align-items-center">
                                            <i class="ti ti-alert-circle fs-2 me-2"></i>
                                            <div>{{ $errors->first() }}</div>
                                        </div>
                                    </div>
                                @endif

                                <form action="{{ route('login.attempt') }}" method="POST" autocomplete="off">
                                    @csrf
                                    <div class="mb-3">
                                        <label for="email" class="form-label required">Email Institusi</label>
                                        <div class="input-group input-group-flat">
                                            <span class="input-group-text text-primary">
                                                <i class="ti ti-mail"></i>
                                            </span>
                                            <input type="email" name="email" id="email" class="form-control"
                                                   value="{{ old('email') }}" placeholder="informatika@ummi.ac.id" required autofocus autocomplete="username">
                                        </div>
                                    </div>

                                    <div class="mb-3">
                                        <label for="password" class="form-label required">Kata Sandi</label>
                                        <div class="input-group input-group-flat">
                                            <span class="input-group-text text-primary">
                                                <i class="ti ti-lock"></i>
                                            </span>
                                            <input type="password" name="password" id="password" class="form-control"
                                                   placeholder="Masukkan kata sandi" required autocomplete="current-password">
                                            <span class="input-group-text">
                                                <a href="#" class="link-secondary" title="Tampilkan kata sandi"
                                                   onclick="togglePwd(); return false;">
                                                    <i class="ti ti-eye" id="pwdIcon"></i>
                                                </a>
                                            </span>
                                        </div>
                                    </div>

                                    <div class="d-flex align-items-center justify-content-between mb-3">
                                        <label class="form-check m-0">
                                            <input type="checkbox" name="remember" value="1" class="form-check-input">
                                            <span class="form-check-label small">Ingat sesi perangkat ini</span>
                                        </label>
                                        <a href="{{ route('home') }}" class="small fw-semibold text-primary text-decoration-none">
                                            <i class="ti ti-arrow-left me-1"></i>Kembali ke Website
                                        </a>
                                    </div>

                                    <div class="form-footer mt-3">
                                        <button type="submit" class="btn btn-primary w-100 py-2">
                                            <i class="ti ti-login me-2"></i>
                                            Masuk ke Dashboard Prodi
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>

                        <div class="text-center text-secondary mt-3 small">
                            &copy; {{ date('Y') }} {{ $prodi->name }} — {{ $prodi->university }}
                        </div>
                    </div>
                </div>

                <div class="col-lg d-none d-lg-block text-center">
                    <img src="{{ asset('assets/img/sign-in.png') }}" class="d-block mx-auto img-fluid" style="max-height: 460px; object-fit: contain;" alt="Ilustrasi Login Panel Prodi">
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/@tabler/core@1.6.1/dist/js/tabler.min.js"></script>
    <script>
        function togglePwd() {
            const input = document.getElementById('password');
            const icon = document.getElementById('pwdIcon');
            if (input.type === 'password') {
                input.type = 'text';
                icon.className = 'ti ti-eye-off';
            } else {
                input.type = 'password';
                icon.className = 'ti ti-eye';
            }
        }
    </script>
</body>
</html>
