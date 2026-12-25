@extends('dashboard.layouts.app')

@section('title', 'Ringkasan Eksekutif')
@section('breadcrumb')
    <li class="current">Ringkasan Eksekutif</li>
@endsection

@section('content')
    <div class="adm-page-head">
        <div>
            <div class="adm-page-kicker">{{ $prodi->faculty }} &bull; {{ $prodi->university }}</div>
            <h1 class="adm-page-title">Ringkasan Eksekutif {{ $prodi->name }}</h1>
            <p class="adm-page-desc">Pantau sumber daya akademik, capaian Tridharma, publikasi informasi, serta pesan layanan masuk secara waktu nyata.</p>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('dashboard.profile.edit') }}" class="btn-ummi-outline">
                <i class="fa-regular fa-pen-to-square"></i> Edit Profil Prodi
            </a>
            <a href="{{ route('dashboard.posts.create') }}" class="btn-ummi">
                <i class="fa-solid fa-plus"></i> Publikasikan Berita
            </a>
        </div>
    </div>

    <!-- Baris 1: 4 Indikator Akademik & Tridharma Utama -->
    <div class="row g-3 mb-4">
        <div class="col-sm-6 col-xl-3">
            <div class="adm-kpi-card">
                <div class="adm-kpi-top">
                    <div>
                        <div class="adm-kpi-label">Dosen &amp; Struktural</div>
                        <div class="adm-kpi-value">{{ $metrics['lecturers_active'] }}</div>
                    </div>
                    <span class="adm-kpi-icon"><i class="fa-solid fa-chalkboard-user"></i></span>
                </div>
                <div class="adm-kpi-foot">
                    <span>{{ $metrics['lecturers_structural'] }} Pejabat Struktural</span>
                    <a href="{{ route('dashboard.lecturers.index') }}" class="adm-kpi-link">Kelola &rarr;</a>
                </div>
            </div>
        </div>

        <div class="col-sm-6 col-xl-3">
            <div class="adm-kpi-card accent-navy">
                <div class="adm-kpi-top">
                    <div>
                        <div class="adm-kpi-label">Struktur Kurikulum OBE</div>
                        <div class="adm-kpi-value">{{ $metrics['courses_total'] }} <span class="fs-6 fw-semibold text-secondary">MK</span></div>
                    </div>
                    <span class="adm-kpi-icon"><i class="fa-solid fa-book-open-cover"></i></span>
                </div>
                <div class="adm-kpi-foot">
                    <span class="tabular-nums">{{ $metrics['total_sks'] }} SKS &bull; {{ $metrics['programs_total'] }} Konsentrasi</span>
                    <a href="{{ route('dashboard.curriculums.index') }}" class="adm-kpi-link">Rincian &rarr;</a>
                </div>
            </div>
        </div>

        <div class="col-sm-6 col-xl-3">
            <div class="adm-kpi-card accent-emerald">
                <div class="adm-kpi-top">
                    <div>
                        <div class="adm-kpi-label">Riset &amp; Pengabdian</div>
                        <div class="adm-kpi-value">{{ $metrics['researches_total'] + $metrics['events_pkm'] }}</div>
                    </div>
                    <span class="adm-kpi-icon"><i class="fa-solid fa-microscope"></i></span>
                </div>
                <div class="adm-kpi-foot">
                    <span>{{ $metrics['researches_total'] }} Penelitian &bull; {{ $metrics['events_pkm'] }} PkM</span>
                    <a href="{{ route('dashboard.researches.index') }}" class="adm-kpi-link">Publikasi &rarr;</a>
                </div>
            </div>
        </div>

        <div class="col-sm-6 col-xl-3">
            <div class="adm-kpi-card accent-amber">
                <div class="adm-kpi-top">
                    <div>
                        <div class="adm-kpi-label">Layanan Masuk Baru</div>
                        <div class="adm-kpi-value">{{ $metrics['unread_messages'] + $metrics['new_admissions'] }}</div>
                    </div>
                    <span class="adm-kpi-icon"><i class="fa-solid fa-inbox-in"></i></span>
                </div>
                <div class="adm-kpi-foot">
                    <span>{{ $metrics['unread_messages'] }} Pesan &bull; {{ $metrics['new_admissions'] }} Pertanyaan Masuk</span>
                    <a href="{{ route('dashboard.messages.index') }}" class="adm-kpi-link">Tindak Lanjut &rarr;</a>
                </div>
            </div>
        </div>
    </div>

    <!-- Baris 2: Distribusi SKS per Semester & Ringkasan Publikasi / Skema Riset -->
    <div class="row g-3 mb-4">
        <div class="col-xl-7">
            <div class="adm-card h-100 d-flex flex-column">
                <div class="adm-card-head">
                    <div>
                        <h2 class="adm-card-title">Sebaran Beban Studi Kurikulum (Semester 1 – 8)</h2>
                        <p class="adm-card-sub">Distribusi nyata SKS mata kuliah aktif yang terdaftar pada basis data kurikulum Prodi.</p>
                    </div>
                    <a href="{{ route('dashboard.curriculums.create') }}" class="btn-ummi-outline btn-ummi-sm">
                        <i class="fa-solid fa-plus"></i> Tambah MK
                    </a>
                </div>
                <div class="adm-card-body flex-grow-1 d-flex flex-column justify-content-between gap-4">
                    <div class="adm-bar-grid">
                        @foreach ($semesterBreakdown as $sem)
                            @php
                                $heightPct = $maxSemesterSks > 0 ? max(8, round(($sem['sks'] / $maxSemesterSks) * 100)) : 8;
                            @endphp
                            <div class="adm-bar-col">
                                <span class="adm-bar-val">{{ $sem['sks'] }} SKS</span>
                                <div class="adm-bar-track" title="Semester {{ $sem['semester'] }}: {{ $sem['courses'] }} Mata Kuliah ({{ $sem['sks'] }} SKS)">
                                    <div class="adm-bar-fill" style="height: {{ $heightPct }}%;"></div>
                                </div>
                                <span class="adm-bar-lbl">Sem {{ $sem['semester'] }}</span>
                                <span class="text-muted tabular-nums" style="font-size: 11px;">{{ $sem['courses'] }} MK</span>
                            </div>
                        @endforeach
                    </div>

                    @php
                        $totalCourses = collect($semesterBreakdown)->sum('courses');
                        $totalSksSem = collect($semesterBreakdown)->sum('sks');
                        $avgSks = count($semesterBreakdown) > 0 ? number_format($totalSksSem / count($semesterBreakdown), 1) : 0;
                        $peakSem = collect($semesterBreakdown)->sortByDesc('sks')->first();
                    @endphp
                    <div class="row g-2 pt-3" style="border-top: 1px solid var(--adm-border-subtle);">
                        <div class="col-6 col-sm-3">
                            <div class="p-2 px-3 rounded-3" style="background: var(--adm-surface-alt); border: 1px solid var(--adm-border);">
                                <div class="text-muted" style="font-size: 11px; font-weight: 600;">TOTAL MK</div>
                                <div class="fw-bold tabular-nums mt-1" style="color: var(--adm-navy); font-size: 15px;">{{ $totalCourses }} MK</div>
                            </div>
                        </div>
                        <div class="col-6 col-sm-3">
                            <div class="p-2 px-3 rounded-3" style="background: var(--adm-surface-alt); border: 1px solid var(--adm-border);">
                                <div class="text-muted" style="font-size: 11px; font-weight: 600;">TOTAL SKS</div>
                                <div class="fw-bold tabular-nums mt-1" style="color: var(--adm-navy); font-size: 15px;">{{ $totalSksSem }} SKS</div>
                            </div>
                        </div>
                        <div class="col-6 col-sm-3">
                            <div class="p-2 px-3 rounded-3" style="background: var(--adm-surface-alt); border: 1px solid var(--adm-border);">
                                <div class="text-muted" style="font-size: 11px; font-weight: 600;">RATA-RATA</div>
                                <div class="fw-bold tabular-nums mt-1" style="color: var(--adm-navy); font-size: 15px;">{{ $avgSks }} SKS/Sem</div>
                            </div>
                        </div>
                        <div class="col-6 col-sm-3">
                            <div class="p-2 px-3 rounded-3" style="background: var(--adm-surface-alt); border: 1px solid var(--adm-border);">
                                <div class="text-muted" style="font-size: 11px; font-weight: 600;">BEBAN PUNCAK</div>
                                <div class="fw-bold tabular-nums mt-1" style="color: var(--adm-navy); font-size: 15px;">Sem {{ $peakSem['semester'] ?? '-' }} ({{ $peakSem['sks'] ?? 0 }})</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-5">
            <div class="adm-card h-100">
                <div class="adm-card-head">
                    <div>
                        <h2 class="adm-card-title">Komposisi Konten &amp; Publikasi</h2>
                        <p class="adm-card-sub">Statistik keterbacaan artikel, unduhan berkas resmi, dan skema riset.</p>
                    </div>
                </div>
                <div class="adm-card-body">
                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <div class="p-3 rounded-3" style="background: var(--adm-surface-alt); border: 1px solid var(--adm-border);">
                                <div class="text-muted" style="font-size: 11.5px; font-weight: 600;">BERITA &amp; PEMBACA</div>
                                <div class="fw-bold fs-5 tabular-nums mt-1" style="color: var(--adm-navy);">
                                    {{ $metrics['posts_published'] }} Artikel
                                </div>
                                <div class="text-secondary tabular-nums" style="font-size: 12px;">
                                    {{ number_format($metrics['posts_views']) }} kali dibaca
                                </div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="p-3 rounded-3" style="background: var(--adm-surface-alt); border: 1px solid var(--adm-border);">
                                <div class="text-muted" style="font-size: 11.5px; font-weight: 600;">BERKAS &amp; UNDUHAN</div>
                                <div class="fw-bold fs-5 tabular-nums mt-1" style="color: var(--adm-navy);">
                                    {{ $metrics['documents_total'] }} Dokumen
                                </div>
                                <div class="text-secondary tabular-nums" style="font-size: 12px;">
                                    {{ number_format($metrics['documents_downloads']) }} kali diunduh
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="fw-bold mb-2" style="font-size: 11.5px; color: var(--adm-text-muted); text-transform: uppercase; letter-spacing: 0.05em;">
                        Skema Penelitian Terdaftar
                    </div>
                    @forelse ($researchByCategory as $cat)
                        @php
                            $pct = $metrics['researches_total'] > 0 ? round(($cat->total / $metrics['researches_total']) * 100) : 0;
                        @endphp
                        <div class="mb-2">
                            <div class="d-flex justify-content-between mb-1" style="font-size: 12.5px;">
                                <span class="fw-semibold" style="color: var(--adm-text);">{{ $cat->category }}</span>
                                <span class="text-secondary tabular-nums">{{ $cat->total }} judul ({{ $pct }}%)</span>
                            </div>
                            <div class="progress rounded-pill" style="height: 8px; background-color: var(--adm-track-bg, #EBF0F7);">
                                <div class="progress-bar rounded-pill" style="width: {{ $pct }}%; background: linear-gradient(90deg, #1976D2 0%, #2196f3 100%);"></div>
                            </div>
                        </div>
                    @empty
                        <p class="text-muted mb-0">Belum ada data penelitian.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    <!-- Baris 3: Kotak Masuk & Pertanyaan Calon Mahasiswa Terbaru -->
    <div class="row g-3 mb-4">
        <div class="col-xl-6">
            <div class="adm-card h-100">
                <div class="adm-card-head">
                    <div>
                        <h2 class="adm-card-title">Kotak Masuk Kontak Terbaru</h2>
                        <p class="adm-card-sub">Pertanyaan &amp; surat kerja sama dari pengunjung website.</p>
                    </div>
                    <a href="{{ route('dashboard.messages.index') }}" class="btn-ummi-outline btn-ummi-sm">Semua Pesan</a>
                </div>
                <div class="adm-table-wrap">
                    <table class="adm-table">
                        <thead>
                            <tr>
                                <th>Pengirim</th>
                                <th>Subjek</th>
                                <th>Status</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($recentMessages as $msg)
                                <tr>
                                    <td>
                                        <div class="fw-semibold">{{ $msg->name }}</div>
                                        <div class="text-muted" style="font-size: 12px;">{{ $msg->email }}</div>
                                    </td>
                                    <td>{{ \Illuminate\Support\Str::limit($msg->subject ?: $msg->message, 38) }}</td>
                                    <td>
                                        @if ($msg->status === 'unread')
                                            <span class="adm-badge adm-badge-amber">Belum Dibaca</span>
                                        @elseif ($msg->status === 'replied')
                                            <span class="adm-badge adm-badge-emerald">Dibalas</span>
                                        @else
                                            <span class="adm-badge adm-badge-muted">Dibaca</span>
                                        @endif
                                    </td>
                                    <td class="text-end">
                                        <a href="{{ route('dashboard.messages.show', $msg) }}" class="btn-ummi-outline btn-ummi-sm">Buka</a>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="4" class="text-center text-muted py-4">Belum ada pesan masuk.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-xl-6">
            <div class="adm-card h-100">
                <div class="adm-card-head">
                    <div>
                        <h2 class="adm-card-title">Pertanyaan Calon Mahasiswa</h2>
                        <p class="adm-card-sub">Konsultasi minat studi calon mahasiswa sebelum diarahkan ke pmb.ummi.ac.id.</p>
                    </div>
                    <a href="{{ route('dashboard.admissions.index') }}" class="btn-ummi-outline btn-ummi-sm">Kelola Pertanyaan</a>
                </div>
                <div class="adm-table-wrap">
                    <table class="adm-table">
                        <thead>
                            <tr>
                                <th>Calon Mahasiswa</th>
                                <th>Topik / Minat Studi</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($recentAdmissions as $adm)
                                <tr>
                                    <td>
                                        <div class="fw-semibold">{{ $adm->full_name }}</div>
                                        <div class="text-muted" style="font-size: 12px;">{{ $adm->origin_school ?: $adm->city }} &bull; {{ $adm->phone }}</div>
                                    </td>
                                    <td>{{ \Illuminate\Support\Str::limit($adm->program_interest ?: 'S1 Teknik Informatika', 34) }}</td>
                                    <td>
                                        @if ($adm->status === 'baru')
                                            <span class="adm-badge adm-badge-blue">Baru</span>
                                        @elseif ($adm->status === 'dihubungi')
                                            <span class="adm-badge adm-badge-amber">Dihubungi</span>
                                        @elseif ($adm->status === 'terdaftar')
                                            <span class="adm-badge adm-badge-emerald">Diarahkan ke PMB</span>
                                        @else
                                            <span class="adm-badge adm-badge-muted">Arsip</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="3" class="text-center text-muted py-4">Belum ada pertanyaan calon mahasiswa.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Baris 4: Agenda/PkM & Audit Log Aktivitas -->
    <div class="row g-3">
        <div class="col-xl-6">
            <div class="adm-card h-100">
                <div class="adm-card-head">
                    <div>
                        <h2 class="adm-card-title">Agenda Akademik &amp; Kegiatan PkM</h2>
                        <p class="adm-card-sub">Jadwal seminar, workshop, dan pengabdian masyarakat.</p>
                    </div>
                    <a href="{{ route('dashboard.events.index') }}" class="btn-ummi-outline btn-ummi-sm">Kelola Kegiatan</a>
                </div>
                <div class="adm-table-wrap">
                    <table class="adm-table">
                        <thead>
                            <tr>
                                <th>Tanggal</th>
                                <th>Kegiatan</th>
                                <th>Kategori</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($upcomingEvents as $ev)
                                <tr>
                                    <td class="tabular-nums text-nowrap fw-semibold">{{ $ev->event_date->format('d M Y') }}</td>
                                    <td>
                                        <a href="{{ route('dashboard.events.edit', $ev) }}" class="text-decoration-none fw-semibold text-dark">
                                            {{ \Illuminate\Support\Str::limit($ev->title, 52) }}
                                        </a>
                                        <div class="text-muted" style="font-size: 12px;">{{ $ev->location }}</div>
                                    </td>
                                    <td>
                                        <span class="adm-badge {{ $ev->type === 'pengabdian' ? 'adm-badge-emerald' : 'adm-badge-navy' }}">
                                            {{ $ev->type === 'pengabdian' ? 'PkM' : 'Agenda' }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="3" class="text-center text-muted py-4">Belum ada jadwal kegiatan.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-xl-6">
            <div class="adm-card h-100">
                <div class="adm-card-head">
                    <div>
                        <h2 class="adm-card-title">Log Aktivitas Pengelola Terkini</h2>
                        <p class="adm-card-sub">Jejak audit nyata perubahan konten di sistem Prodi.</p>
                    </div>
                    <a href="{{ route('dashboard.activities.index') }}" class="btn-ummi-outline btn-ummi-sm">Semua Log</a>
                </div>
                <div class="adm-card-body py-2">
                    @forelse ($recentLogs as $log)
                        <div class="d-flex align-items-start justify-content-between gap-3 py-2 {{ !$loop->last ? 'border-bottom' : '' }}">
                            <div>
                                <div style="font-size: 13px;">
                                    <strong class="text-dark">{{ $log->user?->name ?? 'Sistem' }}</strong>
                                    <span class="adm-badge adm-badge-muted ms-1">{{ $log->module }}</span>
                                </div>
                                <div class="text-secondary mt-1" style="font-size: 12.5px;">{{ $log->description }}</div>
                            </div>
                            <span class="text-muted text-nowrap tabular-nums" style="font-size: 11.5px;">
                                {{ $log->created_at->diffForHumans() }}
                            </span>
                        </div>
                    @empty
                        <p class="text-muted py-3 mb-0">Belum ada aktivitas tercatat.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
@endsection
