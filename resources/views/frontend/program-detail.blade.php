@extends('frontend.layouts.app')

@section('title', $program->title . ' — ' . $prodi->short_name)
@section('meta_description', \Illuminate\Support\Str::limit(strip_tags($program->excerpt ?: $program->description), 160))
@section('meta_image', $program->image_url)

@section('content')
    @include('frontend.partials.breadcrumb', [
        'title' => $program->title,
        'parentTitle' => 'Program & Konsentrasi',
        'parentUrl' => route('programs.index'),
        'subtitle' => 'Detail Program',
    ])

    <section class="th-program-wrapper program-details space-top space-extra2-bottom overflow-hidden">
        <div class="container">
            <div class="row gy-5 gx-xl-5">
                <div class="col-xl-8">
                    <div class="peogram-area">
                        <div class="title-area">
                            <span class="sub-title">{{ $program->category }}</span>
                            <h2 class="sec-title">{{ $program->title }}</h2>
                            <p class="sec-text2 mt-20 mb-0">{{ $program->degree_level }}</p>
                        </div>

                        <div class="global-img mb-35">
                            <img class="w-100 rounded-3" src="{{ $program->banner_url }}" alt="{{ $program->title }}">
                        </div>

                        <div class="prodi-richtext mb-4">{!! \App\Support\RichText::render($program->description) !!}</div>

                        @if (!empty($program->learning_outcomes))
                            <h4 class="h4 mt-40 mb-3">Capaian Pembelajaran Lulusan (CPL)</h4>
                            <div class="checklist style4 mb-4">
                                <ul>
                                    @foreach ($program->learning_outcomes as $cpl)
                                        <li>{{ $cpl }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        @if (!empty($program->career_prospects))
                            <h4 class="h4 mt-40 mb-3">Profil &amp; Prospek Karir Lulusan</h4>
                            <div class="row g-3 mb-4">
                                @foreach ($program->career_prospects as $career)
                                    <div class="col-md-6">
                                        <div class="p-3 border rounded-3 bg-light fw-semibold">
                                            <i class="fa-solid fa-briefcase text-primary me-2"></i>{{ $career }}
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @endif

                        @if ($courses->count() > 0)
                            <h4 class="h4 mt-40 mb-3">Mata Kuliah Inti Konsentrasi Ini</h4>
                            <div class="table-responsive">
                                <table class="table table-bordered align-middle">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Kode</th>
                                            <th>Mata Kuliah</th>
                                            <th>Semester</th>
                                            <th>SKS</th>
                                            <th>Dosen Pengampu</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($courses as $mk)
                                            <tr>
                                                <td class="fw-bold">{{ $mk->code }}</td>
                                                <td>{{ $mk->name }}</td>
                                                <td>Semester {{ $mk->semester }}</td>
                                                <td>{{ $mk->total_credits }} SKS</td>
                                                <td>{{ $mk->lecturer?->name ?: '-' }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @endif
                    </div>
                </div>

                <div class="col-xl-4">
                    <aside class="sidebar-area">
                        <div class="widget widget_info">
                            <h3 class="widget_title">Ikhtisar Akademik</h3>
                            <div class="info-list">
                                <ul>
                                    <li><strong>Jenjang Studi</strong><span>{{ $program->degree_level }}</span></li>
                                    <li><strong>Masa Studi</strong><span>{{ $program->duration }}</span></li>
                                    <li><strong>Beban Kredit</strong><span>{{ $program->credits }} SKS</span></li>
                                    <li><strong>Kuota Penerimaan</strong><span>{{ $program->quota }} Kursi</span></li>
                                    <li><strong>Bahasa Pengantar</strong><span>{{ $program->language }}</span></li>
                                    @if ($program->tuition_info)
                                        <li><strong>Estimasi UKT</strong><span>{{ $program->tuition_info }}</span></li>
                                    @endif
                                </ul>
                            </div>
                        </div>

                        <div class="widget contact_info">
                            <div class="th-widget-contact">
                                <h3 class="widget_title">Konsultasi Peminatan</h3>
                                <form action="{{ route('admission.store') }}" method="POST">
                                    @csrf
                                    <input type="text" name="hp_field" value="" tabindex="-1" autocomplete="off" style="position:absolute;left:-9999px;opacity:0;height:0;width:0;" aria-hidden="true">
                                    <input type="hidden" name="program_interest" value="{{ $program->title }}">
                                    <div class="mb-3">
                                        <input type="text" name="first_name" class="form-control" placeholder="Nama Lengkap*" required>
                                    </div>
                                    <div class="mb-3">
                                        <input type="email" name="email" class="form-control" placeholder="Alamat Email*" required>
                                    </div>
                                    <div class="mb-3">
                                        <input type="text" name="phone" class="form-control" placeholder="Nomor WhatsApp*" required>
                                    </div>
                                    <div class="mb-3">
                                        <input type="text" name="origin_school" class="form-control" placeholder="Asal SMA/SMK/Instansi">
                                    </div>
                                    <div class="mb-3">
                                        <textarea name="message" rows="3" class="form-control" placeholder="Pertanyaan Anda..."></textarea>
                                    </div>
                                    <button type="submit" class="th-btn w-100">Kirim Minat Pendaftaran</button>
                                </form>
                            </div>
                        </div>
                    </aside>
                </div>
            </div>
        </div>
    </section>
@endsection
