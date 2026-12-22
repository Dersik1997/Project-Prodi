@extends('frontend.layouts.app')

@section('title', 'Hubungi Kami — ' . $prodi->short_name)

@section('content')
    @include('frontend.partials.breadcrumb', ['title' => 'Kontak & Layanan'])

    <div class="space overflow-hidden">
        <div class="container th-container4">
            <div class="row gy-4 justify-content-center align-items-center">
                <div class="col-lg-6 col-xl-4">
                    <div class="contact-feature">
                        <div class="box-icon"><i class="fa-solid fa-location-dot"></i></div>
                        <div class="media-body">
                            <h3 class="box-title">Alamat Kampus Utama</h3>
                            <p class="box-text">{{ $prodi->address }}, {{ $prodi->city }} {{ $prodi->postal_code }}</p>
                        </div>
                    </div>
                    <div class="contact-feature">
                        <div class="box-icon"><i class="fa-solid fa-phone-volume"></i></div>
                        <div class="media-body">
                            <h3 class="box-title">Telepon &amp; WhatsApp</h3>
                            <p class="box-text">
                                <a href="tel:{{ $prodi->phone }}">{{ $prodi->phone }}</a>
                                @if ($prodi->whatsapp)
                                    <a href="https://wa.me/{{ $prodi->whatsapp }}" target="_blank">WhatsApp Layanan Prodi</a>
                                @endif
                            </p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 col-xl-4">
                    <div class="contact-image pe-xl-3 ps-xl-3 text-center">
                        <img src="{{ asset('assets/img/normal/contact-image.jpg') }}" alt="Kontak TI UMMI">
                    </div>
                </div>
                <div class="col-lg-6 col-xl-4">
                    <div class="contact-feature">
                        <div class="box-icon"><i class="fa-light fa-envelope"></i></div>
                        <div class="media-body">
                            <h3 class="box-title">Surat Elektronik Resmi</h3>
                            <p class="box-text">
                                <a href="mailto:{{ $prodi->email }}">{{ $prodi->email }}</a>
                            </p>
                        </div>
                    </div>
                    <div class="contact-feature">
                        <div class="box-icon"><i class="fa-solid fa-clock"></i></div>
                        <div class="media-body">
                            <h3 class="box-title">Jam Layanan Sekretariat</h3>
                            <p class="box-text">Senin – Jumat: 08.00 – 16.00 WIB<br>Gedung Fakultas Sains dan Teknologi UMMI</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @if ($prodi->map_embed_url)
        <div class="container-fluid">
            <div class="contact-map style3">
                <iframe src="{{ $prodi->map_embed_url }}" allowfullscreen="" loading="lazy"></iframe>
                <div class="contact-icon"><img src="{{ asset('assets/img/icon/location-dot.svg') }}" alt=""></div>
            </div>
        </div>
    @endif

    <!-- Form Kontak Aktif Terhubung ke Dashboard Kotak Masuk -->
    <div class="space overflow-hidden contact-area-1 position-relative z-index-common" id="contact-sec">
        <div class="container th-container4">
            <div class="row gx-0 gy-40">
                <div class="col-lg-6">
                    <div class="contact-form-v1">
                        <form action="{{ route('contact.store') }}" method="POST" class="contact-form2">
                            @csrf
                            <input type="text" name="hp_field" value="" tabindex="-1" autocomplete="off" style="position:absolute;left:-9999px;opacity:0;height:0;width:0;" aria-hidden="true">
                            <div class="title-area mb-40">
                                <span class="sub-title">LAYANAN SEKRETARIAT PRODI</span>
                                <h2 class="sec-title">Kirim Pesan &amp; Pertanyaan</h2>
                            </div>
                            <div class="row">
                                <div class="form-group style-border col-md-6">
                                    <input type="text" class="form-control" name="name" value="{{ old('name') }}" placeholder="Nama Lengkap*" required>
                                </div>
                                <div class="form-group style-border col-md-6">
                                    <input type="text" class="form-control" name="phone" value="{{ old('phone') }}" placeholder="No. Telepon / WhatsApp">
                                </div>
                                <div class="form-group style-border col-12">
                                    <input type="email" class="form-control" name="email" value="{{ old('email') }}" placeholder="Alamat Email*" required>
                                </div>
                                <div class="form-group style-border col-12">
                                    <select name="subject" class="form-select">
                                        <option value="Informasi Pendaftaran Mahasiswa Baru (PMB)">Informasi Pendaftaran Mahasiswa Baru (PMB)</option>
                                        <option value="Layanan Akademik & Kemahasiswaan">Layanan Akademik &amp; Kemahasiswaan</option>
                                        <option value="Kerja Sama Riset, Magang & Industri">Kerja Sama Riset, Magang &amp; Industri</option>
                                        <option value="Kunjungan Sekolah / Sosialisasi Prodi">Kunjungan Sekolah / Sosialisasi Prodi</option>
                                        <option value="Legalisir & Layanan Alumni">Legalisir &amp; Layanan Alumni</option>
                                    </select>
                                </div>
                                <div class="form-group style-border col-12">
                                    <textarea name="message" cols="30" rows="4" class="form-control" placeholder="Tulis pesan atau pertanyaan Anda*" required>{{ old('message') }}</textarea>
                                </div>
                                <div class="form-btn col-12 mt-15">
                                    <button type="submit" class="th-btn">Kirim Pesan Resmi</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="contact-img">
                        <img src="{{ asset('assets/img/normal/contact-img.jpg') }}" alt="Kontak">
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
