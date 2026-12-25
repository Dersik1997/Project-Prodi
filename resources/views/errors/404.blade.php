<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>404 Halaman Tidak Ditemukan — Teknik Informatika UMMI</title>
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
            max-width: 600px;
            width: 100%;
            background: #FFFFFF;
            border: 1px solid #DCE4EE;
            border-top: 4px solid #1E4FA3;
            border-radius: 14px;
            padding: 42px 36px;
            box-shadow: 0 18px 40px -16px rgba(8, 25, 51, 0.14);
            text-align: center;
        }
        .err-code {
            font-family: "Urbanist", sans-serif;
            font-size: 68px;
            font-weight: 800;
            line-height: 1;
            color: #1E4FA3;
            letter-spacing: -0.03em;
            margin-bottom: 10px;
        }
        .err-btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            height: 44px;
            padding: 0 20px;
            border-radius: 8px;
            font-weight: 600;
            font-size: 14px;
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
        .err-btn-outline:hover {
            border-color: #1E4FA3;
            color: #1E4FA3;
        }
    </style>
</head>
<body>
    <div class="err-card">
        <a href="{{ url('/') }}" class="d-inline-block mb-3">
            <img src="{{ asset('assets/img/logo-prodi-ti.png') }}" alt="TI UMMI" style="height: 44px; width: auto;">
        </a>
        <div class="err-code">404</div>
        <h1 class="h4 fw-bold mb-2">Halaman Tidak Ditemukan</h1>
        <p class="text-secondary mb-4" style="font-size: 14.5px; line-height: 1.65;">
            Maaf, tautan atau halaman yang Anda tuju tidak tersedia atau telah dipindahkan pada Portal Resmi Program Studi Teknik Informatika UMMI.
        </p>

        <form action="{{ url('/pencarian') }}" method="GET" class="d-flex gap-2 mb-4">
            <input type="text" name="q" class="form-control" placeholder="Cari dosen, mata kuliah, berita, atau dokumen..." style="height: 44px; border-radius: 8px; font-size: 14px;">
            <button type="submit" class="err-btn err-btn-primary border-0" style="white-space: nowrap;">
                <i class="fa-regular fa-magnifying-glass"></i> Cari
            </button>
        </form>

        <div class="d-flex flex-wrap justify-content-center gap-2">
            <a href="{{ url('/') }}" class="err-btn err-btn-outline">
                <i class="fa-regular fa-house"></i> Beranda Utama
            </a>
            @if (request()->is('dashboard*'))
                <a href="{{ url('/dashboard') }}" class="err-btn err-btn-primary">
                    <i class="fa-solid fa-grid-2"></i> Kembali ke Dashboard
                </a>
            @else
                <a href="{{ url('/kurikulum') }}" class="err-btn err-btn-outline">Kurikulum</a>
                <a href="{{ url('/kontak') }}" class="err-btn err-btn-outline">Hubungi Prodi</a>
            @endif
        </div>
    </div>
</body>
</html>
