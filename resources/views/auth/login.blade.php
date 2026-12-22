<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login Portal Prodi — {{ $prodi->short_name }}</title>
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('assets/img/favicons/favicon-32x32.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&family=Urbanist:wght@600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/fontawesome.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/dashboard.css') }}?v={{ filemtime(public_path('assets/css/dashboard.css')) }}">
</head>
<body class="adm-body">
    <div class="adm-login-wrap">
        <!-- Left Academic Showcase -->
        <div class="adm-login-Showcase" style="background-image: url('{{ asset('assets/img/hero/ummi-campus.jpg') }}');">
            <div class="d-flex align-items-center justify-content-between">
                <a href="{{ route('home') }}" class="d-inline-flex align-items-center gap-3 text-decoration-none">
                    <img src="{{ asset('assets/img/logo-ummi.png') }}" alt="UMMI" style="height: 46px; width: auto;">
                    <div class="text-white">
                        <div class="fw-bold" style="font-size: 15px; letter-spacing: 0.02em;">TEKNIK INFORMATIKA</div>
                        <div style="font-size: 12px; color: rgba(255,255,255,0.75);">Universitas Muhammadiyah Sukabumi</div>
                    </div>
                </a>
                <span class="px-3 py-1 rounded-pill fw-semibold" style="background: rgba(255,236,64,0.16); border: 1px solid rgba(255,236,64,0.45); color: #FFEC40; font-size: 12px;">
                    Terakreditasi {{ $prodi->accreditation }}
                </span>
            </div>

            <div class="adm-login-quote">
                <div class="text-uppercase fw-bold" style="font-size: 11.5px; letter-spacing: 0.12em; color: #FFEC40;">
                    SISTEM INFORMASI &amp; TATA KELOLA PRODI
                </div>
                <h1>Portal Kontrol Akademik, Tridharma &amp; Publikasi Resmi.</h1>
                <p class="mb-4" style="color: rgba(255,255,255,0.82); font-size: 15px; line-height: 1.7;">
                    Kelola data dosen, struktur kurikulum OBE, penelitian, pengabdian masyarakat, berita, dokumen akreditasi, serta layanan calon mahasiswa dalam satu ruang kerja terpadu.
                </p>
                <div class="d-flex flex-wrap gap-4 pt-3" style="border-top: 1px solid rgba(255,255,255,0.15);">
                    <div>
                        <div class="fw-bold fs-5 tabular-nums">{{ $prodi->code }}</div>
                        <div style="font-size: 12px; color: rgba(255,255,255,0.7);">Kode PDDIKTI Prodi</div>
                    </div>
                    <div>
                        <div class="fw-bold fs-5 tabular-nums">{{ number_format($prodi->stat_students) }}+</div>
                        <div style="font-size: 12px; color: rgba(255,255,255,0.7);">Mahasiswa Aktif</div>
                    </div>
                    <div>
                        <div class="fw-bold fs-5 tabular-nums">{{ $prodi->faculty }}</div>
                        <div style="font-size: 12px; color: rgba(255,255,255,0.7);">Unit Fakultas</div>
                    </div>
                </div>
            </div>

            <div class="d-flex align-items-center justify-content-between" style="font-size: 12.5px; color: rgba(255,255,255,0.68);">
                <span>{{ $prodi->address }}, {{ $prodi->city }}</span>
                <a href="{{ route('home') }}" class="text-white text-decoration-none fw-semibold">
                    <i class="fa-regular fa-arrow-left me-1"></i> Kembali ke Beranda Publik
                </a>
            </div>
        </div>

        <!-- Right Login Form -->
        <div class="adm-login-panel">
            <div class="mb-4">
                <a href="{{ route('home') }}" class="d-inline-block mb-3">
                    <img src="{{ asset('assets/img/logo-ti-ummi.png') }}" alt="Teknik Informatika UMMI" style="height: 46px; width: auto;">
                </a>
                <div class="adm-page-kicker">AUTENTIKASI PENGELOLA</div>
                <h2 class="adm-page-title" style="font-size: 25px;">Masuk ke Panel Kontrol</h2>
                <p class="adm-page-desc">Gunakan akun resmi pengelola Program Studi Teknik Informatika UMMI.</p>
            </div>

            @if (session('success'))
                <div class="adm-alert adm-alert-success">
                    <span><i class="fa-solid fa-circle-check me-2"></i>{{ session('success') }}</span>
                </div>
            @endif

            @if ($errors->any())
                <div class="adm-alert adm-alert-error">
                    <span><i class="fa-solid fa-triangle-exclamation me-2"></i>{{ $errors->first() }}</span>
                </div>
            @endif

            <form action="{{ route('login.attempt') }}" method="POST" class="mb-4">
                @csrf
                <div class="mb-3">
                    <label for="email" class="adm-label">Email Institusi <span class="req">*</span></label>
                    <input type="email" name="email" id="email" class="adm-input" value="{{ old('email', 'admin@ti.ummi.ac.id') }}" placeholder="nama@ti.ummi.ac.id" required autofocus>
                </div>

                <div class="mb-3">
                    <label for="password" class="adm-label">Kata Sandi <span class="req">*</span></label>
                    <div class="position-relative">
                        <input type="password" name="password" id="password" class="adm-input pe-5" value="password" placeholder="Masukkan kata sandi" required>
                        <button type="button" onclick="togglePwd()" class="btn btn-sm position-absolute end-0 top-50 translate-middle-y me-1 text-secondary" aria-label="Tampilkan sandi">
                            <i class="fa-regular fa-eye" id="pwdIcon"></i>
                        </button>
                    </div>
                </div>

                <div class="d-flex align-items-center justify-content-between mb-4">
                    <label class="d-inline-flex align-items-center gap-2" style="font-size: 13px; color: var(--adm-text-secondary); cursor: pointer;">
                        <input type="checkbox" name="remember" value="1" class="form-check-input m-0">
                        Ingat sesi perangkat ini
                    </label>
                    <a href="{{ route('home') }}" class="text-decoration-none" style="font-size: 13px; color: var(--adm-blue); font-weight: 600;">
                        Lihat Website
                    </a>
                </div>

                <button type="submit" class="btn-ummi w-100 py-2" style="font-size: 14px;">
                    <i class="fa-solid fa-right-to-bracket"></i> Masuk ke Dashboard Prodi
                </button>
            </form>

            <div class="pt-3" style="border-top: 1px solid var(--adm-border-subtle);">
                <div class="fw-semibold mb-2" style="font-size: 11.5px; color: var(--adm-text-muted); text-transform: uppercase; letter-spacing: 0.05em;">
                    Akses Cepat Akun Peran (Sandi: password)
                </div>
                <div class="row g-2">
                    <div class="col-4">
                        <button type="button" class="adm-role-chip w-100" onclick="fillAccount('admin@ti.ummi.ac.id')">
                            <div class="fw-bold text-dark">Superadmin</div>
                            <div class="text-muted" style="font-size: 11px;">Admin Prodi</div>
                        </button>
                    </div>
                    <div class="col-4">
                        <button type="button" class="adm-role-chip w-100" onclick="fillAccount('kaprodi@ti.ummi.ac.id')">
                            <div class="fw-bold text-dark">Kaprodi</div>
                            <div class="text-muted" style="font-size: 11px;">Pimpinan</div>
                        </button>
                    </div>
                    <div class="col-4">
                        <button type="button" class="adm-role-chip w-100" onclick="fillAccount('dosen@ti.ummi.ac.id')">
                            <div class="fw-bold text-dark">Dosen</div>
                            <div class="text-muted" style="font-size: 11px;">Editor Riset</div>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function fillAccount(email) {
            document.getElementById('email').value = email;
            document.getElementById('password').value = 'password';
        }
        function togglePwd() {
            const input = document.getElementById('password');
            const icon = document.getElementById('pwdIcon');
            if (input.type === 'password') {
                input.type = 'text';
                icon.className = 'fa-regular fa-eye-slash';
            } else {
                input.type = 'password';
                icon.className = 'fa-regular fa-eye';
            }
        }
    </script>
</body>
</html>
