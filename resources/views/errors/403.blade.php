<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>403 Akses Dibatasi — Portal Kontrol TI UMMI</title>
    <link rel="icon" type="image/png" href="{{ asset('assets/img/logo-prodi-ti.png') }}?v={{ filemtime(public_path('assets/img/logo-prodi-ti.png')) }}">
    <link rel="shortcut icon" type="image/png" href="{{ asset('assets/img/logo-prodi-ti.png') }}?v={{ filemtime(public_path('assets/img/logo-prodi-ti.png')) }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&family=Urbanist:wght@700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/fontawesome.min.css') }}">
    <style>
        body {
            margin: 0;
            min-height: 100vh;
            background: linear-gradient(155deg, #F3F6FA 0%, #E8EFF9 100%);
            font-family: "Plus Jakarta Sans", -apple-system, sans-serif;
            color: #081933;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
        }
        .err-card {
            max-width: 540px;
            width: 100%;
            background: #FFFFFF;
            border: 1px solid #DCE4EE;
            border-top: 4px solid #C52233;
            border-radius: 14px;
            padding: 40px 34px;
            box-shadow: 0 18px 40px -16px rgba(8, 25, 51, 0.14);
            text-align: center;
        }
        .err-icon {
            width: 58px;
            height: 58px;
            border-radius: 14px;
            background: #FDECEE;
            color: #C52233;
            font-size: 24px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 16px;
        }
        .err-btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            height: 42px;
            padding: 0 18px;
            border-radius: 8px;
            font-weight: 600;
            font-size: 13.5px;
            text-decoration: none;
            transition: all 0.18s ease;
        }
        .err-btn-primary {
            background: #1E4FA3;
            color: #FFFFFF;
        }
        .err-btn-primary:hover {
            background: #081933;
            color: #FFFFFF;
        }
        .err-btn-outline {
            background: #F3F6FA;
            border: 1px solid #DCE4EE;
            color: #081933;
        }
    </style>
</head>
<body>
    <div class="err-card">
        <div class="err-icon"><i class="fa-solid fa-lock"></i></div>
        <div class="text-uppercase fw-bold mb-1" style="font-size: 11.5px; letter-spacing: 0.08em; color: #C52233;">OTORISASI HAK AKSES (403)</div>
        <h1 class="h4 fw-bold mb-2">Akses Modul Dibatasi</h1>
        <p class="text-secondary mb-4" style="font-size: 14px; line-height: 1.65;">
            {{ $exception->getMessage() ?: 'Peran akun Anda tidak memiliki izin untuk mengakses halaman ini. Silakan hubungi Super Administrator atau Ketua Program Studi jika Anda memerlukan akses tambahan.' }}
        </p>

        <div class="d-flex flex-wrap justify-content-center gap-2">
            <a href="{{ url('/dashboard') }}" class="err-btn err-btn-primary">
                <i class="fa-solid fa-arrow-left"></i> Kembali ke Ringkasan Dashboard
            </a>
            <a href="{{ url('/') }}" class="err-btn err-btn-outline">
                Beranda Publik
            </a>
        </div>
    </div>
</body>
</html>
