<?php

namespace Database\Seeders;

use App\Models\ActivityLog;
use App\Models\AdmissionInquiry;
use App\Models\AlumniProfile;
use App\Models\Category;
use App\Models\ContactMessage;
use App\Models\Curriculum;
use App\Models\Document;
use App\Models\Event;
use App\Models\Facility;
use App\Models\Faq;
use App\Models\HeroSlide;
use App\Models\Lecturer;
use App\Models\Post;
use App\Models\PostComment;
use App\Models\ProdiProfile;
use App\Models\Program;
use App\Models\Research;
use App\Models\TuitionPackage;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Buat Akun Pengguna Sistem
        $superadmin = User::updateOrCreate(
            ['email' => 'admin@ti.ummi.ac.id'],
            [
                'name' => 'Administrator Prodi TI',
                'role' => 'superadmin',
                'position' => 'Pengelola Sistem Informasi Prodi',
                'nidn' => '0412089101',
                'phone' => '081280408246',
                'avatar' => 'assets/img/blog/author.png',
                'is_active' => true,
                'last_login_at' => now()->subMinutes(15),
                'password' => Hash::make('password'),
            ]
        );

        $kaprodiUser = User::updateOrCreate(
            ['email' => 'kaprodi@ti.ummi.ac.id'],
            [
                'name' => 'Dr. Ir. Fauzan Rahman, S.Kom., M.T.',
                'role' => 'kaprodi',
                'position' => 'Ketua Program Studi Teknik Informatika',
                'nidn' => '0415058502',
                'phone' => '081290001122',
                'avatar' => 'assets/img/mentor/3-2.png',
                'is_active' => true,
                'last_login_at' => now()->subHours(2),
                'password' => Hash::make('password'),
            ]
        );

        $dosenUser = User::updateOrCreate(
            ['email' => 'dosen@ti.ummi.ac.id'],
            [
                'name' => 'Nadia Putri Lestari, S.Kom., M.Kom.',
                'role' => 'dosen',
                'position' => 'Koordinator Riset & Publikasi Ilmiah',
                'nidn' => '0422099003',
                'phone' => '081388776655',
                'avatar' => 'assets/img/mentor/3-1.png',
                'is_active' => true,
                'last_login_at' => now()->subDay(),
                'password' => Hash::make('password'),
            ]
        );

        // 2. Profil Utama Program Studi Teknik Informatika UMMI
        ProdiProfile::query()->delete();
        ProdiProfile::create([
            'name' => 'Program Studi Teknik Informatika',
            'short_name' => 'Teknik Informatika UMMI',
            'code' => '55201',
            'degree' => 'Sarjana Komputer (S.Kom.)',
            'faculty' => 'Fakultas Sains dan Teknologi',
            'university' => 'Universitas Muhammadiyah Sukabumi',
            'accreditation' => 'Baik Sekali',
            'accreditation_number' => 'SK LAM INFOKOM No. 084/SK/LAM-INFOKOM/Ak/S/VIII/2024',
            'established_year' => 2003,
            'tagline' => 'Unggul dalam Rekayasa Perangkat Lunak & Sistem Cerdas Berbudaya Tekno-Religi',
            'short_description' => 'Program Studi Teknik Informatika Universitas Muhammadiyah Sukabumi menyelenggarakan pendidikan tinggi berbasis Outcome-Based Education (OBE) yang memadukan penguasaan teknologi mutakhir dengan nilai-nilai keislaman dan kemuhammadiyahan.',
            'about_title' => 'Mencetak Talenta Digital Inovatif, Profesional, dan Berbudaya Tekno-Religi',
            'about_description' => "Program Studi Teknik Informatika Fakultas Sains dan Teknologi Universitas Muhammadiyah Sukabumi (UMMI) hadir untuk menjawab tantangan transformasi digital di tingkat regional maupun nasional. Kurikulum kami dirancang selaras dengan standar ACM/IEEE, KKNI, serta kebutuhan industri teknologi modern.\n\nMahasiswa dibekali kompetensi mendalam dalam rekayasa perangkat lunak, kecerdasan buatan, sains data, serta keamanan jaringan komputer melalui pembelajaran berbasis proyek nyata, riset kolaboratif bersama dosen, dan program Merdeka Belajar Kampus Merdeka (MBKM).",
            'vision' => 'Menjadi Program Studi Teknik Informatika yang unggul dalam bidang Rekayasa Perangkat Lunak dan Sistem Cerdas dengan berbudaya Tekno-Religi di tingkat nasional pada tahun 2030.',
            'missions' => [
                'Menyelenggarakan pendidikan tinggi bidang informatika berbasis Outcome-Based Education (OBE) yang adaptif terhadap perkembangan teknologi global.',
                'Melaksanakan penelitian inovatif di bidang rekayasa perangkat lunak, kecerdasan buatan, dan jaringan komputer yang berkontribusi pada pengembangan ilmu pengetahuan.',
                'Menyelenggarakan pengabdian kepada masyarakat berbasis solusi teknologi tepat guna untuk pemberdayaan UMKM, pendidikan, dan pemerintahan daerah.',
                'Mengintegrasikan nilai-nilai Al-Islam dan Kemuhammadiyahan (Tekno-Religi) dalam pembentukan karakter sivitas akademika yang berintegritas dan beretika.',
            ],
            'goals' => [
                'Menghasilkan lulusan Sarjana Komputer (S.Kom.) yang kompeten, tersertifikasi, mandiri, dan memiliki daya saing tinggi di industri maupun wirausaha teknologi.',
                'Meningkatkan produktivitas publikasi ilmiah dosen dan mahasiswa pada jurnal nasional terakreditasi SINTA serta jurnal internasional bereputasi.',
                'Memperluas jejaring kemitraan strategis dengan industri teknologi, instansi pemerintah, dan perguruan tinggi dalam serta luar negeri.',
                'Mewujudkan tata kelola program studi yang transparan, akuntabel, dan berbasis sistem informasi terintegrasi.',
            ],
            'kaprodi_name' => 'Dr. Ir. Fauzan Rahman, S.Kom., M.T.',
            'kaprodi_title' => 'Ketua Program Studi Teknik Informatika',
            'kaprodi_photo' => 'assets/img/chancellor/chancellor-img-home-1.jpg',
            'kaprodi_message' => 'Selamat datang di portal resmi Program Studi Teknik Informatika Universitas Muhammadiyah Sukabumi. Kami berkomitmen menghadirkan ekosistem akademik yang kolaboratif, laboratorium komputasi modern, serta bimbingan riset intensif agar setiap mahasiswa mampu bertumbuh menjadi engineer, peneliti, dan inovator berakhlak mulia.',
            'address' => 'Jalan R. Syamsudin, S.H. No. 50, Cikole',
            'city' => 'Kota Sukabumi, Jawa Barat',
            'postal_code' => '43113',
            'email' => 'ti@ummi.ac.id',
            'phone' => '081280408246',
            'whatsapp' => '6281280408246',
            'map_embed_url' => 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3960.785299558805!2d106.931786!3d-6.916254!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e684836776f4027%3A0x6a2c258529e3788f!2sUniversitas%20Muhammadiyah%20Sukabumi!5e0!3m2!1sid!2sid!4v1700000000000!5m2!1sid!2sid',
            'youtube_profile_url' => 'https://www.youtube.com/watch?v=EZfLOSQ8hW8',
            'instagram_url' => 'https://instagram.com/informatika.ummi',
            'facebook_url' => 'https://facebook.com/ummisukabumi',
            'youtube_url' => 'https://youtube.com/@ummisukabumi',
            'linkedin_url' => 'https://linkedin.com/school/universitas-muhammadiyah-sukabumi',
            'stat_students' => 648,
            'stat_lecturers' => 18,
            'stat_alumni' => 1480,
            'stat_partners' => 46,
        ]);

        // 3. Hero Slider Beranda
        HeroSlide::query()->delete();
        $slides = [
            [
                'subtitle' => 'FAKULTAS SAINS DAN TEKNOLOGI — UMMI',
                'title' => 'Selamat Datang di Program Studi Teknik Informatika',
                'description' => 'Unggul dalam bidang Rekayasa Perangkat Lunak dan Sistem Cerdas dengan berbudaya Tekno-Religi. Mempersiapkan lulusan yang kompeten, inovatif, dan berakhlak mulia.',
                'background_image' => 'assets/img/hero/ummi-campus.jpg',
                'primary_button_text' => 'Profil Prodi',
                'primary_button_url' => '/profil',
                'secondary_button_text' => 'Kurikulum & Peminatan',
                'secondary_button_url' => '/program',
                'video_url' => 'https://www.youtube.com/watch?v=EZfLOSQ8hW8',
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'subtitle' => 'KURIKULUM OBE & KAMPUS MERDEKA',
                'title' => 'Ekosistem Riset, Inovasi Digital & Inkubasi Teknologi',
                'description' => 'Didukung laboratorium komputasi modern, dosen tersertifikasi industri, serta kolaborasi riset aktif dalam bidang Cloud Engineering, AI, dan IoT.',
                'background_image' => 'assets/img/hero/hero_1_1.jpg',
                'primary_button_text' => 'Jelajahi Riset',
                'primary_button_url' => '/penelitian',
                'secondary_button_text' => 'Berita Terbaru',
                'secondary_button_url' => '/berita',
                'video_url' => 'https://www.youtube.com/watch?v=EZfLOSQ8hW8',
                'sort_order' => 2,
                'is_active' => true,
            ],
            [
                'subtitle' => 'PENERIMAAN MAHASISWA BARU',
                'title' => 'Bangun Karir Teknologi Masa Depan Bersama TI UMMI',
                'description' => 'Tersedia jalur reguler, kelas karyawan, serta beragam program beasiswa prestasi, KIP-Kuliah, dan beasiswa Persyarikatan Muhammadiyah.',
                'background_image' => 'assets/img/hero/hero_1_2.jpg',
                'primary_button_text' => 'Biaya & Beasiswa',
                'primary_button_url' => '/biaya-pendidikan',
                'secondary_button_text' => 'Hubungi Prodi',
                'secondary_button_url' => '/kontak',
                'video_url' => 'https://www.youtube.com/watch?v=EZfLOSQ8hW8',
                'sort_order' => 3,
                'is_active' => true,
            ],
        ];
        foreach ($slides as $slide) {
            HeroSlide::create($slide);
        }

        // 4. Dosen & Pejabat Struktural
        Lecturer::query()->delete();
        $lecturersData = [
            [
                'nidn' => '0415058502',
                'nip' => '198505152011011001',
                'name' => 'Dr. Ir. Fauzan Rahman, S.Kom., M.T.',
                'slug' => 'fauzan-rahman',
                'structural_position' => 'Ketua Program Studi',
                'functional_position' => 'Lektor Kepala',
                'expertise' => 'Rekayasa Perangkat Lunak & Arsitektur Enterprise',
                'education' => 'S3 Teknik Elektro & Informatika — Institut Teknologi Bandung',
                'email' => 'fauzan.rahman@ummi.ac.id',
                'phone' => '081290001122',
                'office_room' => 'Gedung FST Lt. 2 - Ruang Kaprodi TI',
                'photo' => 'assets/img/mentor/3-2.png',
                'bio' => 'Berfokus pada riset arsitektur perangkat lunak skala besar, microservices, dan tata kelola sistem informasi perguruan tinggi. Aktif sebagai asesor kompetensi bidang Software Engineering serta reviewer jurnal nasional SINTA 2.',
                'courses_taught' => ['Rekayasa Perangkat Lunak', 'Arsitektur & Desain Perangkat Lunak', 'Manajemen Proyek TI', 'Metodologi Penelitian'],
                'sinta_url' => 'https://sinta.kemdikbud.go.id',
                'scholar_url' => 'https://scholar.google.com',
                'linkedin_url' => 'https://linkedin.com',
                'publications_count' => 34,
                'research_count' => 16,
                'abdimas_count' => 12,
                'sort_order' => 1,
                'is_structural' => true,
                'is_active' => true,
            ],
            [
                'nidn' => '0422099003',
                'nip' => '199009222016012002',
                'name' => 'Nadia Putri Lestari, S.Kom., M.Kom.',
                'slug' => 'nadia-putri-lestari',
                'structural_position' => 'Sekretaris Program Studi',
                'functional_position' => 'Lektor',
                'expertise' => 'Kecerdasan Buatan & Pemrosesan Bahasa Alami (NLP)',
                'education' => 'S2 Ilmu Komputer — Universitas Gadjah Mada',
                'email' => 'nadia.putri@ummi.ac.id',
                'phone' => '081388776655',
                'office_room' => 'Gedung FST Lt. 2 - Ruang Sekprodi TI',
                'photo' => 'assets/img/mentor/3-1.png',
                'bio' => 'Peneliti aktif di bidang Natural Language Processing untuk bahasa daerah dan analisis sentimen publik, serta pembimbing tim mahasiswa PKM-KC dan kompetisi Gemastik.',
                'courses_taught' => ['Kecerdasan Buatan', 'Machine Learning', 'Pengolahan Citra Digital', 'Struktur Data'],
                'sinta_url' => 'https://sinta.kemdikbud.go.id',
                'scholar_url' => 'https://scholar.google.com',
                'linkedin_url' => 'https://linkedin.com',
                'publications_count' => 26,
                'research_count' => 12,
                'abdimas_count' => 9,
                'sort_order' => 2,
                'is_structural' => true,
                'is_active' => true,
            ],
            [
                'nidn' => '0408118801',
                'nip' => '198811082014011003',
                'name' => 'Rizky Pratama Hidayat, S.T., M.Kom.',
                'slug' => 'rizky-pratama-hidayat',
                'structural_position' => 'Kepala Laboratorium RPL & Sistem Cerdas',
                'functional_position' => 'Lektor',
                'expertise' => 'Full-Stack Web Engineering, Cloud Computing & DevOps',
                'education' => 'S2 Teknik Informatika — Institut Teknologi Sepuluh Nopember',
                'email' => 'rizky.hidayat@ummi.ac.id',
                'phone' => '081288112233',
                'office_room' => 'Gedung Laboratorium Terpadu Lt. 3',
                'photo' => 'assets/img/mentor/3-3.png',
                'bio' => 'Praktisi dan akademisi di bidang rekayasa aplikasi berbasis cloud, containerization, dan otomatisasi CI/CD. Memegang sertifikasi AWS Certified Solutions Architect.',
                'courses_taught' => ['Pemrograman Web Lanjut', 'Komputasi Awan (Cloud Computing)', 'Basis Data Terdistribusi', 'DevOps & Deployment'],
                'sinta_url' => 'https://sinta.kemdikbud.go.id',
                'scholar_url' => 'https://scholar.google.com',
                'linkedin_url' => 'https://linkedin.com',
                'publications_count' => 21,
                'research_count' => 11,
                'abdimas_count' => 10,
                'sort_order' => 3,
                'is_structural' => true,
                'is_active' => true,
            ],
            [
                'nidn' => '0419038704',
                'nip' => '198703192013011004',
                'name' => 'Hendra Gunawan Saputra, S.Kom., M.T.',
                'slug' => 'hendra-gunawan-saputra',
                'structural_position' => 'Kepala Laboratorium Jaringan & Keamanan Siber',
                'functional_position' => 'Lektor',
                'expertise' => 'Cyber Security, Jaringan Komputer & Internet of Things (IoT)',
                'education' => 'S2 Teknik Komputer & Jaringan — Institut Teknologi Bandung',
                'email' => 'hendra.saputra@ummi.ac.id',
                'phone' => '081277665544',
                'office_room' => 'Gedung Laboratorium Terpadu Lt. 2',
                'photo' => 'assets/img/mentor/3-6.png',
                'bio' => 'Mengembangkan riset keamanan infrastruktur jaringan kampus, sistem deteksi intrusi berbasis AI, dan implementasi smart agriculture berbasis IoT di Kabupaten Sukabumi.',
                'courses_taught' => ['Jaringan Komputer', 'Keamanan Informasi & Siber', 'Internet of Things (IoT)', 'Sistem Operasi'],
                'sinta_url' => 'https://sinta.kemdikbud.go.id',
                'scholar_url' => 'https://scholar.google.com',
                'linkedin_url' => 'https://linkedin.com',
                'publications_count' => 19,
                'research_count' => 10,
                'abdimas_count' => 14,
                'sort_order' => 4,
                'is_structural' => true,
                'is_active' => true,
            ],
            [
                'nidn' => '0403079202',
                'nip' => '199207032018012005',
                'name' => 'Siti Rahmawati Nurjanah, S.Kom., M.Cs.',
                'slug' => 'siti-rahmawati-nurjanah',
                'structural_position' => 'Koordinator Kurikulum, MBKM & Tugas Akhir',
                'functional_position' => 'Asisten Ahli',
                'expertise' => 'Data Science, Business Intelligence & UI/UX Engineering',
                'education' => 'S2 Ilmu Komputer — Universitas Indonesia',
                'email' => 'siti.rahmawati@ummi.ac.id',
                'phone' => '081566778899',
                'office_room' => 'Gedung FST Lt. 2 - Ruang Dosen TI',
                'photo' => 'assets/img/mentor/3-4.png',
                'bio' => 'Mendampingi implementasi program Kampus Merdeka (MSIB, Bangkit, Pertukaran Mahasiswa) serta meneliti analitika data pendidikan dan interaksi manusia-komputer.',
                'courses_taught' => ['Sains Data & Analitika', 'Interaksi Manusia & Komputer', 'Visualisasi Data', 'Statistika Komputasi'],
                'sinta_url' => 'https://sinta.kemdikbud.go.id',
                'scholar_url' => 'https://scholar.google.com',
                'linkedin_url' => 'https://linkedin.com',
                'publications_count' => 17,
                'research_count' => 8,
                'abdimas_count' => 7,
                'sort_order' => 5,
                'is_structural' => true,
                'is_active' => true,
            ],
            [
                'nidn' => '0429129101',
                'nip' => '199112292019012006',
                'name' => 'Dinda Maharani Kusuma, S.Pd., M.Kom.',
                'slug' => 'dinda-maharani-kusuma',
                'structural_position' => null,
                'functional_position' => 'Asisten Ahli',
                'expertise' => 'Pengembangan Aplikasi Mobile & Sistem Informasi Geografis',
                'education' => 'S2 Pendidikan Ilmu Komputer — Universitas Pendidikan Indonesia',
                'email' => 'dinda.kusuma@ummi.ac.id',
                'phone' => '081322446688',
                'office_room' => 'Gedung FST Lt. 2 - Ruang Dosen TI',
                'photo' => 'assets/img/mentor/3-5.png',
                'bio' => 'Fokus penelitian pada pengembangan aplikasi mobile lintas platform (Flutter/Kotlin) dan pemetaan spasial kebencanaan serta pariwisata Jawa Barat.',
                'courses_taught' => ['Pemrograman Perangkat Bergerak', 'Sistem Informasi Geografis', 'Algoritma & Pemrograman', 'Pemrograman Berorientasi Objek'],
                'sinta_url' => 'https://sinta.kemdikbud.go.id',
                'scholar_url' => 'https://scholar.google.com',
                'linkedin_url' => 'https://linkedin.com',
                'publications_count' => 15,
                'research_count' => 7,
                'abdimas_count' => 8,
                'sort_order' => 6,
                'is_structural' => false,
                'is_active' => true,
            ],
            [
                'nidn' => '0411048903',
                'nip' => '198904112017011007',
                'name' => 'Arif Budiman Santoso, S.Si., M.Kom.',
                'slug' => 'arif-budiman-santoso',
                'structural_position' => null,
                'functional_position' => 'Lektor',
                'expertise' => 'Komputasi Matematika, Kriptografi & Algoritma Optimasi',
                'education' => 'S2 Informatika — Institut Teknologi Bandung',
                'email' => 'arif.santoso@ummi.ac.id',
                'phone' => '081233344455',
                'office_room' => 'Gedung FST Lt. 2 - Ruang Dosen TI',
                'photo' => 'assets/img/mentor/3-7.png',
                'bio' => 'Meneliti algoritma metaheuristik, optimasi penjadwalan logistik, serta keamanan data menggunakan kriptografi modern.',
                'courses_taught' => ['Matematika Diskrit', 'Aljabar Linear & Matriks', 'Kriptografi', 'Desain & Analisis Algoritma'],
                'sinta_url' => 'https://sinta.kemdikbud.go.id',
                'scholar_url' => 'https://scholar.google.com',
                'linkedin_url' => 'https://linkedin.com',
                'publications_count' => 22,
                'research_count' => 9,
                'abdimas_count' => 6,
                'sort_order' => 7,
                'is_structural' => false,
                'is_active' => true,
            ],
            [
                'nidn' => '0417089402',
                'nip' => '199408172021012008',
                'name' => 'Aulia Zahra Permata, S.Kom., M.T.',
                'slug' => 'aulia-zahra-permata',
                'structural_position' => null,
                'functional_position' => 'Asisten Ahli',
                'expertise' => 'Technopreneurship, Audit Sistem Informasi & Tata Kelola TI',
                'education' => 'S2 Sistem Informasi — Universitas Diponegoro',
                'email' => 'aulia.permata@ummi.ac.id',
                'phone' => '081399887711',
                'office_room' => 'Gedung FST Lt. 2 - Ruang Dosen TI',
                'photo' => 'assets/img/mentor/3-8.png',
                'bio' => 'Membina inkubator bisnis digital mahasiswa (Technopreneurship) serta meneliti evaluasi tata kelola TI menggunakan framework COBIT 2019 dan ITIL.',
                'courses_taught' => ['Technopreneurship', 'Tata Kelola & Audit TI', 'Analisis & Perancangan Sistem', 'Etika Profesi TI & AIK'],
                'sinta_url' => 'https://sinta.kemdikbud.go.id',
                'scholar_url' => 'https://scholar.google.com',
                'linkedin_url' => 'https://linkedin.com',
                'publications_count' => 12,
                'research_count' => 6,
                'abdimas_count' => 8,
                'sort_order' => 8,
                'is_structural' => false,
                'is_active' => true,
            ],
        ];

        $lecturers = [];
        foreach ($lecturersData as $item) {
            $lecturers[$item['slug']] = Lecturer::create($item);
        }

        // 5. Program Akademik & Bidang Konsentrasi
        Program::query()->delete();
        $programsData = [
            [
                'title' => 'Rekayasa Perangkat Lunak & Cloud Engineering',
                'slug' => 'rekayasa-perangkat-lunak-cloud',
                'category' => 'Konsentrasi Utama',
                'degree_level' => 'S1 - Sarjana Komputer (S.Kom.)',
                'duration' => '8 Semester (4 Tahun)',
                'credits' => 144,
                'language' => 'Indonesia & Inggris',
                'quota' => 90,
                'tuition_info' => 'Rp 4.750.000 / Semester',
                'image' => 'assets/img/academic/academic1-1.jpg',
                'banner_image' => 'assets/img/program/program_inner_1.jpg',
                'excerpt' => 'Fokus pada perancangan arsitektur perangkat lunak modern, pengembangan aplikasi web & mobile skala enterprise, microservices, dan DevOps.',
                'description' => "Konsentrasi Rekayasa Perangkat Lunak (Software Engineering) merupakan keunggulan utama Prodi Teknik Informatika UMMI. Mahasiswa mendalami siklus hidup pengembangan perangkat lunak secara menyeluruh mulai dari rekayasa kebutuhan, arsitektur sistem bersih, pengujian otomatis, hingga orkestrasi cloud.\n\nSetiap mahasiswa mengerjakan capstone project berstandar industri bersama mitra perusahaan teknologi maupun instansi pemerintahan.",
                'career_prospects' => ['Full-Stack Software Engineer', 'Cloud & DevOps Architect', 'Mobile App Developer', 'System Analyst & Product Engineer', 'QA Automation Engineer'],
                'learning_outcomes' => [
                    'Mampu merancang, membangun, dan menguji perangkat lunak berskala enterprise dengan prinsip clean architecture.',
                    'Menguasai manajemen infrastruktur cloud modern, CI/CD pipeline, serta keamanan aplikasi web dan mobile.',
                    'Mampu memimpin tim pengembang perangkat lunak dengan metodologi Agile/Scrum secara kolaboratif.',
                ],
                'is_featured' => true,
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'title' => 'Kecerdasan Buatan & Sains Data (AI & Data Science)',
                'slug' => 'kecerdasan-buatan-sains-data',
                'category' => 'Konsentrasi Utama',
                'degree_level' => 'S1 - Sarjana Komputer (S.Kom.)',
                'duration' => '8 Semester (4 Tahun)',
                'credits' => 144,
                'language' => 'Indonesia & Inggris',
                'quota' => 60,
                'tuition_info' => 'Rp 4.750.000 / Semester',
                'image' => 'assets/img/academic/academic1-2.jpg',
                'banner_image' => 'assets/img/program/program_inner_2.jpg',
                'excerpt' => 'Mempelajari machine learning, deep learning, computer vision, pemrosesan bahasa alami (NLP), dan rekayasa big data untuk pengambilan keputusan cerdas.',
                'description' => "Konsentrasi Kecerdasan Buatan & Sains Data membekali mahasiswa dengan fondasi matematika komputasi, pemodelan prediktif, deep learning, dan implementasi model AI ke dalam sistem produksi (MLOps).\n\nRiset mahasiswa diarahkan pada solusi cerdas untuk agribisnis, kesehatan, kebencanaan, dan transformasi layanan publik.",
                'career_prospects' => ['AI / Machine Learning Engineer', 'Data Scientist & Data Analyst', 'Computer Vision Engineer', 'Business Intelligence Specialist'],
                'learning_outcomes' => [
                    'Mampu membangun dan mengevaluasi model machine learning serta deep learning untuk data terstruktur maupun tidak terstruktur.',
                    'Menguasai pipeline pengolahan data, visualisasi analitik, serta integrasi API model cerdas ke aplikasi.',
                    'Memahami etika kecerdasan buatan dan tata kelola privasi data sesuai standar regulasi.',
                ],
                'is_featured' => true,
                'sort_order' => 2,
                'is_active' => true,
            ],
            [
                'title' => 'Keamanan Siber & Internet of Things (Cyber Security & IoT)',
                'slug' => 'keamanan-siber-dan-iot',
                'category' => 'Konsentrasi Utama',
                'degree_level' => 'S1 - Sarjana Komputer (S.Kom.)',
                'duration' => '8 Semester (4 Tahun)',
                'credits' => 144,
                'language' => 'Indonesia & Inggris',
                'quota' => 50,
                'tuition_info' => 'Rp 4.750.000 / Semester',
                'image' => 'assets/img/academic/academic1-3.jpg',
                'banner_image' => 'assets/img/program/program_inner_1.jpg',
                'excerpt' => 'Mengintegrasikan arsitektur jaringan komputer modern, ethical hacking, kriptografi, serta rekayasa sistem tertanam berbasis sensor IoT.',
                'description' => "Konsentrasi ini dirancang untuk menjawab tingginya kebutuhan tenaga ahli keamanan informasi dan rekayasa perangkat terhubung (IoT). Mahasiswa berlatih langsung di Laboratorium Jaringan menggunakan perangkat router enterprise, simulasi SOC, dan mikrokontroler industri.",
                'career_prospects' => ['Cyber Security Analyst / Pentester', 'Network & Infrastructure Engineer', 'IoT Solutions Architect', 'Security Operations Center (SOC) Specialist'],
                'learning_outcomes' => [
                    'Mampu merancang topologi jaringan aman, melakukan audit kerentanan, serta mitigasi insiden siber.',
                    'Mampu merancang ekosistem perangkat IoT terintegrasi sensor, gateway, dan dashboard pemantauan real-time.',
                    'Siap mengikuti sertifikasi kompetensi jaringan dan keamanan informasi berstandar internasional.',
                ],
                'is_featured' => true,
                'sort_order' => 3,
                'is_active' => true,
            ],
            [
                'title' => 'Program Kelas Karyawan & Rekognisi Pembelajaran Lampau (RPL)',
                'slug' => 'kelas-karyawan-dan-rpl',
                'category' => 'Program Fleksibel',
                'degree_level' => 'S1 - Sarjana Komputer (S.Kom.)',
                'duration' => '4 - 8 Semester (Sesuai Konversi)',
                'credits' => 144,
                'language' => 'Bahasa Indonesia',
                'quota' => 45,
                'tuition_info' => 'Rp 5.250.000 / Semester',
                'image' => 'assets/img/academic/academic1-1.jpg',
                'banner_image' => 'assets/img/program/program_inner_2.jpg',
                'excerpt' => 'Program perkuliahan blended learning dengan jadwal fleksibel bagi profesional, staf TI, dan lulusan D3 yang ingin melanjutkan studi S1.',
                'description' => "Dirancang khusus bagi praktisi yang telah bekerja namun ingin meningkatkan kualifikasi akademik Sarjana Komputer (S.Kom.) tanpa meninggalkan karir profesional. Mendukung skema blended learning terstruktur dengan standar mutu akademik yang setara kelas reguler.",
                'career_prospects' => ['IT Manager & Team Lead', 'Enterprise System Consultant', 'Technopreneur', 'ASN / Spesialis Pemerintahan Digital'],
                'learning_outcomes' => [
                    'Mampu menyelaraskan pengalaman praktis industri dengan metodologi rekayasa informatika ilmiah.',
                    'Mampu memimpin proyek transformasi digital di lingkungan kerja masing-masing.',
                ],
                'is_featured' => true,
                'sort_order' => 4,
                'is_active' => true,
            ],
        ];

        $programs = [];
        foreach ($programsData as $p) {
            $programs[$p['slug']] = Program::create($p);
        }

        // 6. Kurikulum & Mata Kuliah Semester 1 - 8
        Curriculum::query()->delete();
        $courses = [
            ['TIF101', 'Algoritma dan Pemrograman Dasar', 1, 2, 1, 'Wajib Prodi', null, 'dinda-maharani-kusuma', 'Konsep dasar logika pemrograman, struktur kontrol, fungsi, dan pemecahan masalah komputasional.'],
            ['TIF102', 'Matematika Diskrit', 1, 3, 0, 'Wajib Prodi', null, 'arif-budiman-santoso', 'Logika proposisi, himpunan, relasi, kombinatorika, dan teori graf untuk ilmu komputer.'],
            ['TIF103', 'Pengantar Teknologi Informasi & Tekno-Religi', 1, 2, 0, 'Wajib Universitas (AIK)', null, 'aulia-zahra-permata', 'Fondasi ekosistem komputasi modern terintegrasi etika Islam dan kemuhammadiyahan.'],
            ['TIF201', 'Struktur Data dan Algoritma', 2, 2, 1, 'Wajib Prodi', null, 'nadia-putri-lestari', 'Implementasi array, linked list, stack, queue, tree, hash table, dan analisis kompleksitas.'],
            ['TIF202', 'Aljabar Linear dan Matriks', 2, 3, 0, 'Wajib Prodi', null, 'arif-budiman-santoso', 'Ruang vektor, nilai eigen, dan operasi matriks sebagai fondasi grafika komputer serta AI.'],
            ['TIF203', 'Arsitektur dan Organisasi Komputer', 2, 3, 0, 'Wajib Prodi', null, 'hendra-gunawan-saputra', 'Organisasi prosesor, memori, sistem bus, dan bahasa rakitan.'],
            ['TIF301', 'Pemrograman Berorientasi Objek (OOP)', 3, 2, 1, 'Wajib Prodi', 'rekayasa-perangkat-lunak-cloud', 'dinda-maharani-kusuma', 'Enkapsulasi, pewarisan, polimorfisme, SOLID principles, dan design patterns dasar.'],
            ['TIF302', 'Sistem Basis Data', 3, 2, 1, 'Wajib Prodi', 'rekayasa-perangkat-lunak-cloud', 'rizky-pratama-hidayat', 'Pemodelan ERD, normalisasi, SQL lanjut, transaksi, dan optimasi indeks basis data.'],
            ['TIF303', 'Sistem Operasi', 3, 2, 1, 'Wajib Prodi', 'keamanan-siber-dan-iot', 'hendra-gunawan-saputra', 'Manajemen proses, konkurensi, penjadwalan CPU, memori virtual, dan administrasi Linux.'],
            ['TIF401', 'Rekayasa Perangkat Lunak', 4, 3, 0, 'Wajib Prodi', 'rekayasa-perangkat-lunak-cloud', 'fauzan-rahman', 'Analisis kebutuhan, UML, metodologi Agile Scrum, pengujian perangkat lunak, dan penjaminan mutu.'],
            ['TIF402', 'Jaringan Komputer', 4, 2, 1, 'Wajib Prodi', 'keamanan-siber-dan-iot', 'hendra-gunawan-saputra', 'Model OSI/TCP-IP, subnetting, routing & switching, serta administrasi infrastruktur jaringan.'],
            ['TIF403', 'Kecerdasan Buatan (Artificial Intelligence)', 4, 2, 1, 'Wajib Prodi', 'kecerdasan-buatan-sains-data', 'nadia-putri-lestari', 'Search algorithms, representasi pengetahuan, penalaran probabilistik, dan pengantar pembelajaran mesin.'],
            ['TIF501', 'Pemrograman Web Full-Stack', 5, 2, 1, 'Peminatan RPL', 'rekayasa-perangkat-lunak-cloud', 'rizky-pratama-hidayat', 'Pengembangan aplikasi web modern dengan arsitektur MVC/REST API, Laravel, autentikasi, dan keamanan web.'],
            ['TIF502', 'Machine Learning & Data Mining', 5, 2, 1, 'Peminatan AI & Data', 'kecerdasan-buatan-sains-data', 'nadia-putri-lestari', 'Supervised & unsupervised learning, feature engineering, evaluasi model, dan deployment model.'],
            ['TIF503', 'Interaksi Manusia dan Komputer (UI/UX)', 5, 2, 1, 'Wajib Prodi', null, 'siti-rahmawati-nurjanah', 'User research, information architecture, usability testing, dan sistem desain antarmuka.'],
            ['TIF601', 'Pemrograman Perangkat Bergerak (Mobile)', 6, 2, 1, 'Peminatan RPL', 'rekayasa-perangkat-lunak-cloud', 'dinda-maharani-kusuma', 'Rekayasa aplikasi mobile Android/iOS modern terintegrasi cloud API dan penyimpanan lokal.'],
            ['TIF602', 'Komputasi Awan & DevOps', 6, 2, 1, 'Peminatan RPL', 'rekayasa-perangkat-lunak-cloud', 'rizky-pratama-hidayat', 'Docker container, CI/CD automation, cloud deployment, monitoring, dan skalabilitas layanan.'],
            ['TIF603', 'Keamanan Informasi & Ethical Hacking', 6, 2, 1, 'Peminatan Jaringan', 'keamanan-siber-dan-iot', 'hendra-gunawan-saputra', 'Uji penetrasi aplikasi & jaringan, OWASP Top 10, kriptografi terapan, dan digital forensics.'],
            ['TIF701', 'Kerja Praktik / Magang Industri (MBKM)', 7, 3, 0, 'Wajib Prodi', null, 'siti-rahmawati-nurjanah', 'Implementasi kompetensi informatika langsung pada proyek industri mitra atau instansi pemerintah.'],
            ['TIF702', 'Metodologi Penelitian Informatika', 7, 2, 0, 'Wajib Prodi', null, 'fauzan-rahman', 'Penyusunan proposal tugas akhir, studi literatur sistematis, desain eksperimen, dan penulisan ilmiah.'],
            ['TIF703', 'Technopreneurship & Inkubasi Produk Digital', 7, 2, 1, 'Wajib Prodi', null, 'aulia-zahra-permata', 'Validasi ide startup, business model canvas, MVP engineering, dan pitching produk teknologi.'],
            ['TIF801', 'Tugas Akhir / Skripsi', 8, 6, 0, 'Wajib Prodi', null, 'fauzan-rahman', 'Penelitian mandiri dan pengembangan artefak perangkat lunak/model cerdas sebagai syarat kelulusan S1.'],
            ['TIF802', 'Etika Profesi TI & Kepemimpinan Tekno-Religi', 8, 2, 0, 'Wajib Universitas (AIK)', null, 'aulia-zahra-permata', 'Regulasi UU ITE, pelindungan data pribadi, kode etik profesi informatika, dan kepemimpinan Islami.'],
        ];

        foreach ($courses as [$code, $name, $sem, $theory, $lab, $cat, $progSlug, $lecSlug, $desc]) {
            Curriculum::create([
                'code' => $code,
                'name' => $name,
                'semester' => $sem,
                'credits_theory' => $theory,
                'credits_lab' => $lab,
                'total_credits' => $theory + $lab,
                'category' => $cat,
                'program_id' => $progSlug ? ($programs[$progSlug]->id ?? null) : null,
                'lecturer_id' => $lecSlug ? ($lecturers[$lecSlug]->id ?? null) : null,
                'description' => $desc,
                'is_active' => true,
            ]);
        }

        // 7. Penelitian & Publikasi Ilmiah
        Research::query()->delete();
        $researches = [
            [
                'title' => 'Deteksi Dini Penyakit Tanaman Padi Berbasis Lightweight Convolutional Neural Network pada Perangkat Edge di Kabupaten Sukabumi',
                'slug' => 'deteksi-dini-penyakit-tanaman-padi-cnn-sukabumi',
                'lecturer_id' => $lecturers['nadia-putri-lestari']->id,
                'lead_researcher' => 'Nadia Putri Lestari, S.Kom., M.Kom.',
                'team_members' => 'Rizky Pratama Hidayat, M.Kom., MuhammadRafly (Mahasiswa TI)',
                'category' => 'Hibah Kemdiktisaintek',
                'year' => 2026,
                'funding_source' => 'Hibah Penelitian Fundamental DRTPM Kemdiktisaintek',
                'funding_amount' => 48500000,
                'journal_name' => 'Jurnal Nasional Teknik Elektro dan Teknologi Informasi (SINTA 1)',
                'publication_url' => 'https://sinta.kemdikbud.go.id',
                'image' => 'assets/img/research/research_1_1.jpg',
                'abstract' => 'Penelitian ini mengembangkan arsitektur MobileNetV3 terkuantisasi yang berjalan langsung pada perangkat Android tanpa koneksi internet untuk membantu kelompok tani mendeteksi hawar daun bakteri dan blas padi dengan akurasi 96,4%.',
                'content' => "Ketahanan pangan di wilayah Sukabumi Selatan sering terkendala keterlambatan identifikasi penyakit tanaman padi. Tim peneliti Prodi Teknik Informatika UMMI mengumpulkan 8.400 citra daun padi lokal untuk melatih model deep learning ringan.\n\nModel yang dihasilkan memiliki ukuran di bawah 6 MB dengan waktu inferensi 42 milidetik pada smartphone kelas menengah, serta telah diuji coba langsung bersama tiga gabungan kelompok tani mitra.",
                'status' => 'published',
                'is_featured' => true,
            ],
            [
                'title' => 'Arsitektur Microservices Berbasis Event-Driven untuk Integrasi Sistem Informasi Akademik dan Penjaminan Mutu Perguruan Tinggi',
                'slug' => 'arsitektur-microservices-event-driven-siakad-spmi',
                'lecturer_id' => $lecturers['fauzan-rahman']->id,
                'lead_researcher' => 'Dr. Ir. Fauzan Rahman, S.Kom., M.T.',
                'team_members' => 'Siti Rahmawati Nurjanah, M.Cs., Aulia Zahra Permata, M.T.',
                'category' => 'Publikasi Jurnal Internasional',
                'year' => 2026,
                'funding_source' => 'LPPM Universitas Muhammadiyah Sukabumi',
                'funding_amount' => 25000000,
                'journal_name' => 'International Journal of Advanced Computer Science and Applications (Scopus Q3)',
                'publication_url' => 'https://scholar.google.com',
                'image' => 'assets/img/research/research_1_2.jpg',
                'abstract' => 'Merancang pola sinkronisasi data asinkron antar layanan akademik, pelaporan PDDIKTI, dan dashboard akreditasi OBE menggunakan message broker untuk memangkas latensi pelaporan hingga 68%.',
                'content' => "Sistem informasi perguruan tinggi monolitik sering mengalami bottleneck saat periode pengisian KRS dan penarikan data akreditasi. Riset ini mengevaluasi penerapan pola CQRS dan Event-Driven Architecture pada skala kampus menengah-besar.",
                'status' => 'published',
                'is_featured' => true,
            ],
            [
                'title' => 'Sistem Pemantauan Kualitas Air Tambak Udang Real-Time Berbasis LoRaWAN dan Analitika Prediktif IoT',
                'slug' => 'pemantauan-kualitas-air-tambak-lorawan-iot',
                'lecturer_id' => $lecturers['hendra-gunawan-saputra']->id,
                'lead_researcher' => 'Hendra Gunawan Saputra, S.Kom., M.T.',
                'team_members' => 'Arif Budiman Santoso, M.Kom., Fajar Siddiq (Mahasiswa TI)',
                'category' => 'Hibah Kemdiktisaintek',
                'year' => 2025,
                'funding_source' => 'Hibah Riset Terapan Vokasi & Industri Pesisir Pelabuhanratu',
                'funding_amount' => 52000000,
                'journal_name' => 'Jurnal RESTI (Rekayasa Sistem dan Teknologi Informasi) - SINTA 2',
                'publication_url' => 'https://sinta.kemdikbud.go.id',
                'image' => 'assets/img/research/research_1_3.jpg',
                'abstract' => 'Implementasi jaringan sensor nirkabel jarak jauh berbasis LoRaWAN untuk memantau pH, suhu, salinitas, dan oksigen terlarut pada kawasan pesisir Pelabuhanratu Sukabumi.',
                'content' => "Node sensor dirancang tahan korosi dengan panel surya mandiri dan mengirimkan telemetri setiap 5 menit ke server cloud kampus untuk memberikan peringatan dini anomali kualitas air melalui WhatsApp Gateway.",
                'status' => 'published',
                'is_featured' => true,
            ],
            [
                'title' => 'Analisis Sentimen Bahasa Campuran Indonesia-Sunda pada Layanan Publik Menggunakan Fine-Tuned IndoBERT',
                'slug' => 'analisis-sentimen-indonesia-sunda-indobert',
                'lecturer_id' => $lecturers['nadia-putri-lestari']->id,
                'lead_researcher' => 'Nadia Putri Lestari, S.Kom., M.Kom.',
                'team_members' => 'Siti Rahmawati Nurjanah, M.Cs.',
                'category' => 'Publikasi SINTA 1-2',
                'year' => 2025,
                'funding_source' => 'Riset Unggulan Fakultas Sains dan Teknologi UMMI',
                'funding_amount' => 18000000,
                'journal_name' => 'Jurnal Ilmu Komputer dan Informasi (JIKI UI - SINTA 2)',
                'publication_url' => 'https://sinta.kemdikbud.go.id',
                'image' => 'assets/img/research/research_1_4.jpg',
                'abstract' => 'Membangun korpus code-switching Indonesia-Sunda dari aspirasi warga Jawa Barat serta meningkatkan F1-Score klasifikasi topik keluhan publik menjadi 91,8%.',
                'content' => "Aspirasi masyarakat daerah di media sosial sering menggunakan campuran bahasa Indonesia dan bahasa Sunda sehari-hari yang sulit diproses oleh model NLP standar.",
                'status' => 'published',
                'is_featured' => false,
            ],
            [
                'title' => 'Deteksi Serangan DDoS dan Anomali Trafik Jaringan Kampus Menggunakan Ensemble Extreme Gradient Boosting',
                'slug' => 'deteksi-serangan-ddos-jaringan-kampus-xgboost',
                'lecturer_id' => $lecturers['hendra-gunawan-saputra']->id,
                'lead_researcher' => 'Hendra Gunawan Saputra, S.Kom., M.T.',
                'team_members' => 'Rizky Pratama Hidayat, M.Kom.',
                'category' => 'Riset Internal UMMI',
                'year' => 2025,
                'funding_source' => 'LPPM UMMI',
                'funding_amount' => 16500000,
                'journal_name' => 'Jurnal Sistem Informasi Bisnis (SINTA 2)',
                'publication_url' => 'https://sinta.kemdikbud.go.id',
                'image' => 'assets/img/research/research_1_5.jpg',
                'abstract' => 'Evaluasi fitur NetFlow waktu nyata untuk mengidentifikasi trafik serangan lapisan aplikasi dan volumetrik dengan tingkat false positive di bawah 0,8%.',
                'content' => "Penelitian diterapkan pada gateway laboratorium terpadu untuk menguji ketahanan layanan e-learning selama periode ujian akhir semester.",
                'status' => 'published',
                'is_featured' => false,
            ],
            [
                'title' => 'Pemetaan Spasial Risiko Bencana Tanah Longsor Berbasis WebGIS dan Multi-Criteria Decision Making di Sukabumi',
                'slug' => 'pemetaan-spasial-risiko-longsor-webgis-sukabumi',
                'lecturer_id' => $lecturers['dinda-maharani-kusuma']->id,
                'lead_researcher' => 'Dinda Maharani Kusuma, S.Pd., M.Kom.',
                'team_members' => 'Arif Budiman Santoso, M.Kom., Tim Riset Geoinformatika TI',
                'category' => 'Inovasi Mahasiswa & Dosen',
                'year' => 2026,
                'funding_source' => 'Kolaborasi Riset Daerah & BPBD',
                'funding_amount' => 22000000,
                'journal_name' => 'Jurnal Teknologi Informasi dan Ilmu Komputer (JTIIK - SINTA 2)',
                'publication_url' => 'https://sinta.kemdikbud.go.id',
                'image' => 'assets/img/research/research_1_6.jpg',
                'abstract' => 'Platform WebGIS interaktif yang menggabungkan data kemiringan lereng, curah hujan, dan tata guna lahan untuk mendukung kesiapsiagaan desa tangguh bencana.',
                'content' => "Sistem dilengkapi antarmuka pelaporan warga berbasis PWA yang tetap dapat menyimpan koordinat GPS saat sinyal seluler lemah.",
                'status' => 'ongoing',
                'is_featured' => true,
            ],
        ];

        foreach ($researches as $r) {
            Research::create($r);
        }

        // 8. Pengabdian Masyarakat (PkM) & Agenda Acara
        Event::query()->delete();
        $events = [
            [
                'title' => 'Seminar Nasional Informatika & AI 2026: Rekayasa Sistem Cerdas Beretika untuk Transformasi Daerah',
                'slug' => 'seminar-nasional-informatika-dan-ai-2026',
                'type' => 'agenda',
                'category_label' => 'Seminar Nasional',
                'event_date' => '2026-12-22',
                'end_date' => '2026-12-22',
                'time_range' => '08:30 - 15:30 WIB',
                'location' => 'Auditorium Utama Universitas Muhammadiyah Sukabumi',
                'organizer' => 'Prodi Teknik Informatika & HMIF UMMI',
                'speaker' => 'Dr. Ir. Fauzan Rahman, M.T. & Praktisi Principal AI Engineer Industri',
                'image' => 'assets/img/event/event-1-1.jpg',
                'excerpt' => 'Forum ilmiah tahunan yang mempertemukan akademisi, mahasiswa, dan praktisi industri dalam membahas penerapan AI generatif dan rekayasa perangkat lunak modern.',
                'content' => "Seminar Nasional Informatika & AI (SEMNASTI) merupakan agenda unggulan Program Studi Teknik Informatika UMMI yang menghadirkan sesi keynote speaker, panel diskusi industri, serta presentasi makalah ilmiah mahasiswa dan peneliti dari berbagai perguruan tinggi.",
                'registration_url' => '/kontak',
                'is_featured' => true,
                'status' => 'upcoming',
            ],
            [
                'title' => 'Bootcamp Intensif Full-Stack Laravel 12 & Cloud Deployment bagi Mahasiswa Tingkat Akhir',
                'slug' => 'bootcamp-fullstack-laravel-12-cloud-deployment',
                'type' => 'agenda',
                'category_label' => 'Workshop & Bootcamp',
                'event_date' => '2027-01-14',
                'end_date' => '2027-01-16',
                'time_range' => '09:00 - 16:00 WIB',
                'location' => 'Laboratorium Rekayasa Perangkat Lunak Lt. 3 FST UMMI',
                'organizer' => 'Laboratorium RPL Teknik Informatika UMMI',
                'speaker' => 'Rizky Pratama Hidayat, S.T., M.Kom.',
                'image' => 'assets/img/event/event-1-2.jpg',
                'excerpt' => 'Pelatihan praktis 3 hari merancang arsitektur aplikasi enterprise, pengujian otomatis, hingga publikasi ke cloud VPS menggunakan Docker dan GitHub Actions.',
                'content' => "Kegiatan ini bertujuan meningkatkan kesiapan portofolio teknis mahasiswa sebelum memasuki program magang industri MBKM maupun pengerjaan tugas akhir rekayasa perangkat lunak.",
                'registration_url' => '/kontak',
                'is_featured' => true,
                'status' => 'upcoming',
            ],
            [
                'title' => 'PkM Digitalisasi Katalog Produk, Pembukuan Keuangan & Pemasaran UMKM Kreatif Kecamatan Cisaat',
                'slug' => 'pkm-digitalisasi-umkm-kreatif-cisaat-sukabumi',
                'type' => 'pengabdian',
                'category_label' => 'Pengabdian Masyarakat (PkM)',
                'event_date' => '2026-11-28',
                'end_date' => '2026-11-29',
                'time_range' => '08:00 - 14:00 WIB',
                'location' => 'Aula Pusat Pemberdayaan UMKM Cisaat, Kabupaten Sukabumi',
                'organizer' => 'Tim Dosen & Mahasiswa PkM Teknik Informatika UMMI',
                'speaker' => 'Aulia Zahra Permata, S.Kom., M.T. & Tim Mahasiswa TI',
                'image' => 'assets/img/event/event-1-3.jpg',
                'excerpt' => 'Pendampingan implementasi aplikasi kasir berbasis web, pembuatan katalog digital, serta optimasi keamanan transaksi QRIS bagi 35 pelaku UMKM lokal.',
                'content' => "Sebagai wujud pelaksanaan Caturdharma Perguruan Tinggi Muhammadiyah, tim dosen dan mahasiswa Prodi Teknik Informatika UMMI merancang platform katalog UMKM ringan dan memberikan pelatihan literasi keamanan transaksi digital.",
                'registration_url' => null,
                'is_featured' => true,
                'status' => 'completed',
            ],
            [
                'title' => 'PkM Pelatihan Literasi Keamanan Siber & Pengelolaan Jaringan Sekolah bagi Guru SMK se-Kota Sukabumi',
                'slug' => 'pkm-pelatihan-keamanan-siber-guru-smk-sukabumi',
                'type' => 'pengabdian',
                'category_label' => 'Pengabdian Masyarakat (PkM)',
                'event_date' => '2026-12-18',
                'end_date' => '2026-12-18',
                'time_range' => '08:30 - 15:00 WIB',
                'location' => 'Laboratorium Jaringan & Cyber Security FST UMMI',
                'organizer' => 'Lab Jaringan TI UMMI & MGMP TKJ Kota Sukabumi',
                'speaker' => 'Hendra Gunawan Saputra, S.Kom., M.T.',
                'image' => 'assets/img/event/event-2-1.jpg',
                'excerpt' => 'Workshop penguatan keamanan server ujian sekolah, manajemen bandwidth MikroTik, dan perlindungan data pribadi siswa.',
                'content' => "Kegiatan pengabdian masyarakat yang bermitra dengan Musyawarah Guru Mata Pelajaran (MGMP) Teknik Komputer dan Jaringan untuk meningkatkan ketahanan infrastruktur TI sekolah menengah di Sukabumi.",
                'registration_url' => '/kontak',
                'is_featured' => true,
                'status' => 'upcoming',
            ],
            [
                'title' => 'Kuliah Tamu Alumni & Industri: Menembus Karir Software Engineer di Perusahaan Teknologi Global',
                'slug' => 'kuliah-tamu-alumni-karir-software-engineer',
                'type' => 'agenda',
                'category_label' => 'Kuliah Tamu & Alumni',
                'event_date' => '2027-01-25',
                'end_date' => '2027-01-25',
                'time_range' => '13:00 - 16:00 WIB',
                'location' => 'Ruang Seminar FST UMMI & Live Streaming',
                'organizer' => 'Ikatan Alumni Teknik Informatika UMMI',
                'speaker' => 'Rangga Aditya, S.Kom. (Senior Backend Engineer - Alumni 2019)',
                'image' => 'assets/img/event/event-2-2.jpg',
                'excerpt' => 'Sesi berbagi pengalaman teknis system design interview, budaya engineering modern, dan bedah CV langsung bersama alumni TI UMMI.',
                'content' => "Jembatan kolaborasi antara mahasiswa aktif dengan jejaring alumni Teknik Informatika UMMI yang telah berkiprah di berbagai perusahaan teknologi nasional dan multinasional.",
                'registration_url' => '/kontak',
                'is_featured' => false,
                'status' => 'upcoming',
            ],
            [
                'title' => 'PkM Implementasi Sistem Informasi Administrasi Desa & Layanan Surat Mandiri di Desa Sukalarang',
                'slug' => 'pkm-sistem-informasi-desa-mandiri-sukalarang',
                'type' => 'pengabdian',
                'category_label' => 'Pengabdian Masyarakat (PkM)',
                'event_date' => '2026-10-19',
                'end_date' => '2026-10-20',
                'time_range' => '09:00 - 15:00 WIB',
                'location' => 'Kantor Desa Sukalarang, Kabupaten Sukabumi',
                'organizer' => 'Prodi Teknik Informatika UMMI',
                'speaker' => 'Dinda Maharani Kusuma, S.Pd., M.Kom.',
                'image' => 'assets/img/event/event-2-3.jpg',
                'excerpt' => 'Serah terima dan pelatihan pengoperasian portal pelayanan surat pengantar warga terintegrasi arsip digital perangkat desa.',
                'content' => "Mempercepat waktu pelayanan administrasi surat warga dari rata-rata 2 hari menjadi kurang dari 15 menit melalui digitalisasi template dan verifikasi terpusat.",
                'registration_url' => null,
                'is_featured' => false,
                'status' => 'completed',
            ],
        ];

        foreach ($events as $e) {
            Event::create($e);
        }

        // 9. Kategori & Berita / Artikel
        Category::query()->delete();
        $catsData = [
            ['Berita Akademik', 'berita-akademik', 'Informasi perkuliahan, kurikulum OBE, dan kegiatan akademik resmi Prodi.', 'assets/img/icon/sidebar-cat1.svg', 1],
            ['Prestasi Mahasiswa', 'prestasi-mahasiswa', 'Capaian kompetisi nasional, hackathon, PKM, dan karya inovatif mahasiswa.', 'assets/img/icon/sidebar-cat2.svg', 2],
            ['Riset & Teknologi', 'riset-dan-teknologi', 'Ulasan hasil penelitian dosen, publikasi ilmiah, dan tren teknologi terkini.', 'assets/img/icon/sidebar-cat3.svg', 3],
            ['Kemahasiswaan & HMIF', 'kemahasiswaan-hmif', 'Kegiatan Himpunan Mahasiswa Teknik Informatika dan komunitas belajar.', 'assets/img/icon/sidebar-cat4.svg', 4],
            ['Pengumuman & PMB', 'pengumuman-pmb', 'Pengumuman resmi jadwal akademik, sidang skripsi, beasiswa, dan PMB.', 'assets/img/icon/sidebar-cat5.svg', 5],
        ];
        $categories = [];
        foreach ($catsData as [$name, $slug, $desc, $icon, $order]) {
            $categories[$slug] = Category::create([
                'name' => $name,
                'slug' => $slug,
                'description' => $desc,
                'icon' => $icon,
                'sort_order' => $order,
            ]);
        }

        Post::query()->delete();
        $postsData = [
            [
                'category_id' => $categories['prestasi-mahasiswa']->id,
                'user_id' => $superadmin->id,
                'author_name' => 'Humas Prodi TI',
                'title' => 'Tim Mahasiswa Teknik Informatika UMMI Raih Medali Perak Kategori Pengembangan Perangkat Lunak Nasional',
                'slug' => 'tim-mahasiswa-ti-ummi-raih-medali-perak-perangkat-lunak-nasional',
                'excerpt' => 'Inovasi platform pemantauan rantai pasok hasil pertanian berbasis IoT dan AI mengantarkan tim mahasiswa TI UMMI meraih penghargaan tingkat nasional.',
                'content' => "Kebanggaan kembali diraih oleh sivitas akademika Program Studi Teknik Informatika Universitas Muhammadiyah Sukabumi. Tim kolaborasi mahasiswa angkatan 2023 berhasil menyabet Medali Perak pada ajang kompetisi pengembangan perangkat lunak mahasiswa tingkat nasional.\n\nAplikasi yang dikembangkan bernama AgriTrace, sebuah platform ketertelusuran distribusi komoditas pertanian Sukabumi yang dilengkapi prediksi permintaan pasar berbasis machine learning. Keberhasilan ini merupakan buah dari pembinaan intensif di Laboratorium RPL & Sistem Cerdas Prodi TI UMMI.",
                'image' => 'assets/img/blog/blog_1_1.jpg',
                'tags' => 'Prestasi, Hackathon, Software Engineering, Mahasiswa TI',
                'views_count' => 342,
                'is_featured' => true,
                'status' => 'published',
                'published_at' => now()->subDays(2),
            ],
            [
                'category_id' => $categories['berita-akademik']->id,
                'user_id' => $kaprodiUser->id,
                'author_name' => 'Dr. Ir. Fauzan Rahman, M.T.',
                'title' => 'Prodi Teknik Informatika UMMI Perkuat Implementasi Kurikulum OBE Terintegrasi Sertifikasi Industri',
                'slug' => 'prodi-ti-ummi-perkuat-kurikulum-obe-sertifikasi-industri',
                'excerpt' => 'Penyelarasan kurikulum Outcome-Based Education memastikan setiap lulusan mengantongi portofolio proyek nyata dan sertifikasi kompetensi BNSP maupun vendor global.',
                'content' => "Program Studi Teknik Informatika UMMI menggelar lokakarya evaluasi kurikulum berbasis Outcome-Based Education (OBE) bersama dewan penasihat industri, asosiasi APTIKOM, dan perwakilan pengguna lulusan.\n\nMelalui penguatan ini, mata kuliah inti pada konsentrasi Rekayasa Perangkat Lunak, Kecerdasan Buatan, serta Keamanan Siber terhubung langsung dengan skema uji kompetensi profesi sehingga lulusan memiliki keunggulan kompetitif sesaat setelah diwisuda.",
                'image' => 'assets/img/blog/blog_1_2.jpg',
                'tags' => 'Kurikulum OBE, Akreditasi, Sertifikasi, Akademik',
                'views_count' => 289,
                'is_featured' => true,
                'status' => 'published',
                'published_at' => now()->subDays(5),
            ],
            [
                'category_id' => $categories['riset-dan-teknologi']->id,
                'user_id' => $dosenUser->id,
                'author_name' => 'Nadia Putri Lestari, M.Kom.',
                'title' => ' Empat Proposal Riset Dosen Teknik Informatika UMMI Lolos Pendanaan Hibah Kemdiktisaintek 2026',
                'slug' => 'empat-proposal-riset-dosen-ti-ummi-lolos-hibah-kemdiktisaintek-2026',
                'excerpt' => 'Topik riset mencakup edge AI pertanian presisi, keamanan jaringan LoRaWAN pesisir, NLP bahasa daerah, dan tata kelola layanan pemerintahan digital.',
                'content' => "Capaian riset dosen Program Studi Teknik Informatika UMMI terus menunjukkan tren positif dengan lolosnya empat judul penelitian kompetitif nasional tahun anggaran 2026.\n\nSeluruh skema penelitian ini turut melibatkan mahasiswa semester 6 dan 7 sebagai asisten peneliti, sehingga mempercepat penyelesaian tugas akhir berbasis publikasi jurnal terakreditasi tanpa skripsi konvensional.",
                'image' => 'assets/img/blog/blog_1_3.jpg',
                'tags' => 'Hibah Riset, Artificial Intelligence, Publikasi SINTA, Dosen',
                'views_count' => 214,
                'is_featured' => true,
                'status' => 'published',
                'published_at' => now()->subDays(9),
            ],
            [
                'category_id' => $categories['kemahasiswaan-hmif']->id,
                'user_id' => $superadmin->id,
                'author_name' => 'HMIF UMMI',
                'title' => 'HMIF UMMI Gelar Informatics Study Club: Kelas Malam Rutin Web, UI/UX, dan Cyber Security',
                'slug' => 'hmif-ummi-gelar-informatics-study-club-komunitas',
                'excerpt' => 'Wadah peer-learning mingguan antar angkatan untuk mengasah kemampuan koding praktis, kontribusi open-source, dan persiapan kompetisi.',
                'content' => "Himpunan Mahasiswa Teknik Informatika (HMIF) UMMI resmi membuka pendaftaran kelompok belajar komunitas Informatics Study Club semester berjalan. Kegiatan dilaksanakan setiap Jumat sore di ruang Co-Working FST dengan mentor dari kakak tingkat berprestasi dan alumni.",
                'image' => 'assets/img/blog/blog-s-1-1.jpg',
                'tags' => 'HMIF, Study Club, Komunitas, Coding',
                'views_count' => 176,
                'is_featured' => false,
                'status' => 'published',
                'published_at' => now()->subDays(14),
            ],
            [
                'category_id' => $categories['pengumuman-pmb']->id,
                'user_id' => $superadmin->id,
                'author_name' => 'Sekretariat Prodi TI',
                'title' => 'Jadwal Pendaftaran Sidang Proposal, Seminar Hasil, dan Komprehensif Semester Ganjil 2026/2027',
                'slug' => 'jadwal-pendaftaran-sidang-proposal-dan-skripsi-ganjil-2026',
                'excerpt' => 'Mahasiswa tingkat akhir diharapkan melengkapi berkas persyaratan bimbingan dan cek plagiarisme melalui portal berkas akademik sebelum batas waktu.',
                'content' => "Diberitahukan kepada seluruh mahasiswa Program Studi Teknik Informatika yang sedang menempuh mata kuliah Tugas Akhir/Skripsi bahwa pendaftaran gelombang I sidang akhir semester ganjil telah dibuka. Seluruh formulir pengajuan dapat diunduh langsung pada menu Berkas & Dokumen di website ini.",
                'image' => 'assets/img/blog/blog-s-1-2.jpg',
                'tags' => 'Pengumuman, Skripsi, Tugas Akhir, Akademik',
                'views_count' => 418,
                'is_featured' => false,
                'status' => 'published',
                'published_at' => now()->subDays(18),
            ],
        ];

        $createdPosts = [];
        foreach ($postsData as $postItem) {
            $postItem['title'] = trim($postItem['title']);
            $createdPosts[] = Post::create($postItem);
        }

        PostComment::query()->delete();
        PostComment::create([
            'post_id' => $createdPosts[0]->id,
            'name' => 'Rafi Akbar (Mahasiswa TI 2024)',
            'email' => 'rafi.akbar@student.ummi.ac.id',
            'comment' => 'Selamat untuk kakak-kakak tim AgriTrace! Sangat menginspirasi kami angkatan baru untuk ikut aktif di laboratorium riset.',
            'is_approved' => true,
        ]);
        PostComment::create([
            'post_id' => $createdPosts[1]->id,
            'name' => 'Dimas Prasetyo, S.Kom.',
            'email' => 'dimas.alumni@gmail.com',
            'comment' => 'Langkah penyelarasan kurikulum OBE dengan sertifikasi cloud dan software engineering ini sangat relevan dengan kebutuhan rekrutmen industri saat ini.',
            'is_approved' => true,
        ]);

        // 10. Fasilitas & Laboratorium
        Facility::query()->delete();
        $facilities = [
            [
                'name' => 'Laboratorium Rekayasa Perangkat Lunak & Cloud',
                'slug' => 'lab-rekayasa-perangkat-lunak-cloud',
                'category' => 'Laboratorium',
                'location' => 'Gedung Laboratorium Terpadu Lt. 3',
                'capacity' => '40 Workstation Core i7',
                'image' => 'assets/img/campus/campus-1-1.jpg',
                'description' => 'Dilengkapi 40 PC spesifikasi tinggi, server lokal container Docker/Kubernetes, dual-monitor setup untuk praktikum pemrograman web, mobile, dan basis data.',
                'features' => ['40 PC Core i7 RAM 32GB', 'Local GitLab & CI/CD Server', 'Smart Interactive Board 75"', 'Akses Internet Fiber Dedicated'],
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'name' => 'Laboratorium Jaringan Komputer, IoT & Cyber Security',
                'slug' => 'lab-jaringan-iot-cyber-security',
                'category' => 'Laboratorium',
                'location' => 'Gedung Laboratorium Terpadu Lt. 2',
                'capacity' => '36 Kursi Praktikum',
                'image' => 'assets/img/campus/campus-1-2.jpg',
                'description' => 'Fasilitas praktikum administrasi jaringan menggunakan perangkat router Cisco, MikroTik, rak server fisik, serta kit pengembangan sensor IoT & LoRaWAN.',
                'features' => ['Rack Server & Router Cisco/MikroTik', 'Sandbox Simulasi Cyber Defense', '30+ IoT & Embedded Development Kit', 'Perangkat Pengujian Jaringan Nirkabel'],
                'sort_order' => 2,
                'is_active' => true,
            ],
            [
                'name' => 'Laboratorium Kecerdasan Buatan & Sains Data',
                'slug' => 'lab-kecerdasan-buatan-sains-data',
                'category' => 'Laboratorium',
                'location' => 'Gedung Laboratorium Terpadu Lt. 3',
                'capacity' => '32 Workstation GPU',
                'image' => 'assets/img/campus/campus-1-3.jpg',
                'description' => 'Pusat riset deep learning, pengolahan citra, dan analitika big data yang didukung server akselerasi GPU RTX untuk eksperimen tugas akhir dosen dan mahasiswa.',
                'features' => ['Dedicated GPU Compute Node', 'JupyterHub Campus Cluster', 'Dataset & Research Repository', 'Ruang Diskusi Kelompok Riset'],
                'sort_order' => 3,
                'is_active' => true,
            ],
            [
                'name' => 'Ruang Co-Working, Inkubator Startup & Sekretariat HMIF',
                'slug' => 'ruang-coworking-inkubator-hmif',
                'category' => 'Pusat Riset & Komunitas',
                'location' => 'Gedung FST Lt. 1',
                'capacity' => '50 Mahasiswa',
                'image' => 'assets/img/campus/campus-3-1.jpg',
                'description' => 'Ruang kolaborasi terbuka bagi mahasiswa untuk berdiskusi proyek, mengembangkan rintisan startup digital, dan menyelenggarakan study club mingguan.',
                'features' => ['Meja Kolaborasi Modular', 'High-Speed Wi-Fi 6', 'Layar Presentasi Nirkabel', 'Pojok Literasi Teknologi'],
                'sort_order' => 4,
                'is_active' => true,
            ],
            [
                'name' => 'Ruang Kelas Smart Classroom Berpendingin Udara',
                'slug' => 'smart-classroom-fst-ummi',
                'category' => 'Ruang Akademik',
                'location' => 'Gedung Fakultas Sains dan Teknologi',
                'capacity' => '40 - 45 Mahasiswa / Kelas',
                'image' => 'assets/img/campus/campus-3-2.jpg',
                'description' => 'Ruang perkuliahan ergonomis yang terintegrasi Learning Management System (LMS) UMMI, proyektor laser HD, dan sistem audio hybrid learning.',
                'features' => ['Proyektor HD & Audio Hybrid', 'AC Sentral & Kursi Ergonomis', 'Integrasi Presensi Digital QR'],
                'sort_order' => 5,
                'is_active' => true,
            ],
            [
                'name' => 'Perpustakaan Pusat & Akses Jurnal Digital Bereputasi',
                'slug' => 'perpustakaan-dan-jurnal-digital',
                'category' => 'Fasilitas Kampus',
                'location' => 'Gedung Perpustakaan UMMI',
                'capacity' => '200 Pengunjung',
                'image' => 'assets/img/campus/campus-3-3.jpg',
                'description' => 'Koleksi ribuan literatur ilmu komputer cetak dan e-book, repositori skripsi digital, serta akses ke pangkalan data jurnal ilmiah nasional dan internasional.',
                'features' => ['Akses E-Journal & E-Book', 'Ruang Baca Hening & Kubikel Tugas Akhir', 'Layanan Cek Turnitin & Sitasi Mendeley'],
                'sort_order' => 6,
                'is_active' => true,
            ],
        ];
        foreach ($facilities as $f) {
            Facility::create($f);
        }

        // 11. Alumni & Kisah Mahasiswa
        AlumniProfile::query()->delete();
        $alumniList = [
            [
                'name' => 'Rangga Aditya Pratama, S.Kom.',
                'nim' => '1530511012',
                'graduation_year' => 2019,
                'job_title' => 'Senior Backend Engineer',
                'company' => 'PT Telkom Digital Indonesia (Bandung)',
                'photo' => 'assets/img/story/story-1-1.jpg',
                'testimonial' => 'Fondasi algoritma, arsitektur perangkat lunak, dan budaya kerja tim yang saya pelajari di Teknik Informatika UMMI menjadi bekal luar biasa saat menangani sistem berskala jutaan pengguna.',
                'rating' => 5.0,
                'linkedin_url' => 'https://linkedin.com',
                'category' => 'alumni',
                'is_featured' => true,
                'is_active' => true,
            ],
            [
                'name' => 'Syifa Fauziah Rahma, S.Kom.',
                'nim' => '1730511044',
                'graduation_year' => 2021,
                'job_title' => 'Data Scientist & BI Lead',
                'company' => 'Bank Syariah Nasional (Jakarta)',
                'photo' => 'assets/img/story/story-1-3.jpg',
                'testimonial' => 'Dosen-dosen TI UMMI sangat terbuka melibatkan mahasiswa dalam proyek hibah penelitian. Pengalaman publikasi jurnal semasa kuliah memudahkan saya meniti karir di bidang Data Science perbankan.',
                'rating' => 5.0,
                'linkedin_url' => 'https://linkedin.com',
                'category' => 'alumni',
                'is_featured' => true,
                'is_active' => true,
            ],
            [
                'name' => 'Ilham Maulana Yusuf, S.Kom.',
                'nim' => '1630511028',
                'graduation_year' => 2020,
                'job_title' => 'Founder & CTO',
                'company' => 'Sukabumi Cloud Nusantara',
                'photo' => 'assets/img/story/story-1-2.jpg',
                'testimonial' => 'Melalui mata kuliah Technopreneurship dan inkubasi bisnis kampus, proyek tugas akhir kami berkembang menjadi software house yang kini melayani puluhan rumah sakit dan UMKM di Jawa Barat.',
                'rating' => 5.0,
                'linkedin_url' => 'https://linkedin.com',
                'category' => 'alumni',
                'is_featured' => true,
                'is_active' => true,
            ],
            [
                'name' => 'Nabila Khairunnisa, S.Kom.',
                'nim' => '1830511009',
                'graduation_year' => 2022,
                'job_title' => 'Product Designer (UI/UX)',
                'company' => 'EdTech Nusantara (Yogyakarta)',
                'photo' => 'assets/img/story/story-1-4.jpg',
                'testimonial' => 'Kurikulum TI UMMI tidak hanya mengajarkan cara menulis kode yang rapi, tetapi juga empati terhadap pengguna dan etika profesi yang kuat.',
                'rating' => 4.9,
                'linkedin_url' => 'https://linkedin.com',
                'category' => 'alumni',
                'is_featured' => true,
                'is_active' => true,
            ],
            [
                'name' => 'Muhammad Farhan Al-Ghifari',
                'nim' => '2330511015',
                'graduation_year' => 2027,
                'job_title' => 'Mahasiswa Semester 5 & Awardee MSIB Cloud',
                'company' => 'Himpunan Mahasiswa Teknik Informatika UMMI',
                'photo' => 'assets/img/story/story-1-5.jpg',
                'testimonial' => 'Lingkungan belajar di TI UMMI sangat suportif. Akses laboratorium terbuka bagi kelompok riset mahasiswa dan kakak tingkat di HMIF aktif membimbing melalui study club.',
                'rating' => 5.0,
                'linkedin_url' => 'https://linkedin.com',
                'category' => 'mahasiswa',
                'is_featured' => true,
                'is_active' => true,
            ],
        ];
        foreach ($alumniList as $al) {
            AlumniProfile::create($al);
        }

        // 12. Buat sampel file PDF nyata di public/uploads/documents & seed tabel documents
        $docDir = public_path('uploads/documents');
        if (! File::exists($docDir)) {
            File::makeDirectory($docDir, 0755, true);
        }

        Document::query()->delete();
        $docsData = [
            ['Buku Pedoman Akademik Prodi Teknik Informatika TA 2026/2027', 'pedoman-akademik-ti-ummi-2026', 'DOK/TI-UMMI/AKD/01/2026', 'pedoman', 'Panduan resmi peraturan akademik, perwalian KRS, beban studi SKS, konversi MBKM, dan evaluasi studi mahasiswa.', 'PDF', '1.4 MB', 2026, 428],
            ['Panduan Penulisan & Pelaksanaan Tugas Akhir / Skripsi (Jalur Reguler & Publikasi Jurnal)', 'panduan-tugas-akhir-skripsi-ti-ummi', 'DOK/TI-UMMI/TA/02/2026', 'pedoman', 'Pedoman sistematika penulisan skripsi, jalur ekuivalensi artikel SINTA 1-3, tata cara bimbingan, dan rubrik penilaian sidang.', 'PDF', '1.8 MB', 2026, 615],
            ['Sertifikat & Surat Keputusan Akreditasi Baik Sekali LAM INFOKOM', 'sk-akreditasi-lam-infokom-ti-ummi', '084/SK/LAM-INFOKOM/Ak/S/VIII/2024', 'akreditasi', 'Salinan resmi sertifikat dan SK Akreditasi Program Studi Sarjana Teknik Informatika UMMI untuk keperluan melamar kerja/CPNS.', 'PDF', '950 KB', 2024, 1290],
            ['Dokumen Struktur Kurikulum Outcome-Based Education (OBE) Teknik Informatika', 'dokumen-kurikulum-obe-ti-ummi', 'DOK/TI-UMMI/KUR/03/2025', 'kurikulum', 'Sebaran mata kuliah semester 1-8, matriks CPL-CPMK, profil lulusan, dan peta jalur konsentrasi.', 'PDF', '2.1 MB', 2025, 340],
            ['Formulir Pengajuan Surat Pengantar Kerja Praktik (KP) & Magang Industri', 'formulir-pengajuan-kerja-praktik-kp', 'FRM/TI-UMMI/KP-01', 'formulir', 'Formulir permohonan surat pengantar magang/kerja praktik beserta lembar persetujuan dosen wali dan koordinator KP.', 'PDF', '420 KB', 2026, 512],
            ['Formulir Pendaftaran Seminar Proposal & Sidang Akhir Skripsi', 'formulir-pendaftaran-sidang-skripsi', 'FRM/TI-UMMI/TA-04', 'formulir', 'Berkas ceklis persyaratan pendaftaran seminar proposal, kartu kendali bimbingan minimal 8 kali, dan bebas pinjaman lab.', 'PDF', '380 KB', 2026, 487],
        ];

        foreach ($docsData as [$title, $slug, $num, $cat, $desc, $type, $size, $year, $downloads]) {
            $relativePath = "uploads/documents/{$slug}.pdf";
            $fullPath = public_path($relativePath);
            if (! File::exists($fullPath)) {
                File::put($fullPath, $this->generateMinimalPdf($title, $num, $desc));
            }

            Document::create([
                'title' => $title,
                'slug' => $slug,
                'document_number' => $num,
                'category' => $cat,
                'description' => $desc,
                'file_path' => $relativePath,
                'file_type' => $type,
                'file_size' => $size,
                'published_year' => $year,
                'download_count' => $downloads,
                'is_active' => true,
            ]);
        }

        // 13. Paket Biaya Pendidikan & Beasiswa
        TuitionPackage::query()->delete();
        $tuitions = [
            [
                'name' => 'Program S1 Reguler Teknik Informatika',
                'subtitle' => 'Perkuliahan Senin – Jumat (Pagi/Siang)',
                'fee_range' => 'Rp 4.750.000',
                'period_label' => 'per semester (UKT Terpadu)',
                'image' => 'assets/img/normal/price-img1.jpg',
                'scholarships' => [
                    'Beasiswa KIP-Kuliah Kemdiktisaintek (Bebas Biaya Kuliah 8 Semester + Biaya Hidup).',
                    'Beasiswa Unggulan Kader Persyarikatan Muhammadiyah (Potongan DPP hingga 50%).',
                    'Beasiswa Prestasi Akademik Rapor & Juara LKS/Olimpiade Sains.',
                ],
                'additional_costs' => [
                    'Sudah termasuk biaya praktikum laboratorium komputer reguler.',
                    'Dana Pengembangan Pendidikan (DPP) dibayarkan hanya sekali di awal tahun pertama.',
                ],
                'payment_options' => [
                    'Pembayaran penuh di awal semester (Potongan apresiasi 5%).',
                    'Skema angsuran bertahap 3x per semester melalui Virtual Account Bank Mitra.',
                ],
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'name' => 'Program S1 Kelas Karyawan & Konversi D3 (RPL)',
                'subtitle' => 'Jadwal Fleksibel Blended Learning (Sore / Akhir Pekan)',
                'fee_range' => 'Rp 5.250.000',
                'period_label' => 'per semester',
                'image' => 'assets/img/normal/price-img2.jpg',
                'scholarships' => [
                    'Potongan khusus kemitraan instansi pemerintah/perusahaan (minimal 5 peserta kolektif).',
                    'Beasiswa alumni SMA/SMK Muhammadiyah & Aisyiyah.',
                ],
                'additional_costs' => [
                    'Asesmen konversi SKS awal bagi lulusan D3/Politeknik atau praktisi berpengalaman.',
                    'Akses penuh LMS hybrid, rekaman perkuliahan, dan laboratorium akhir pekan.',
                ],
                'payment_options' => [
                    'Pembayaran semesteran atau cicilan bulanan terjadwal.',
                    'Dukungan administrasi surat izin belajar bagi pegawai instansi/perusahaan.',
                ],
                'sort_order' => 2,
                'is_active' => true,
            ],
            [
                'name' => 'Program Sertifikasi Kompetensi & Bootcamp Prodi',
                'subtitle' => 'Pendampingan Uji Kompetensi BNSP & Sertifikasi Cloud/DevOps',
                'fee_range' => 'Subsidi Prodi 50% - 100%',
                'period_label' => 'khusus mahasiswa aktif TI UMMI',
                'image' => 'assets/img/normal/price-img3.jpg',
                'scholarships' => [
                    'Subsidi penuh biaya uji sertifikasi BNSP skema Junior Web/Mobile Developer bagi mahasiswa semester 7.',
                ],
                'additional_costs' => [
                    'Modul persiapan uji kompetensi dan simulasi asesmen bersama asesor internal.',
                ],
                'payment_options' => [
                    'Terintegrasi dengan program Surat Keterangan Pendamping Ijazah (SKPI).',
                ],
                'sort_order' => 3,
                'is_active' => true,
            ],
        ];
        foreach ($tuitions as $t) {
            TuitionPackage::create($t);
        }

        // 14. FAQ
        Faq::query()->delete();
        $faqs = [
            ['Apa status akreditasi Program Studi Teknik Informatika UMMI saat ini?', 'Program Studi S1 Teknik Informatika Universitas Muhammadiyah Sukabumi telah terakreditasi "Baik Sekali" oleh Lembaga Akreditasi Mandiri Informatika dan Komputer (LAM INFOKOM). Salinan SK dan sertifikat resmi dapat diunduh langsung pada menu Berkas.', 'Umum & Akreditasi', 1],
            ['Apa saja bidang peminatan atau konsentrasi yang tersedia di TI UMMI?', 'Terdapat 3 konsentrasi utama sesuai kebutuhan industri modern: (1) Rekayasa Perangkat Lunak & Cloud Engineering, (2) Kecerdasan Buatan & Sains Data (AI & Data Science), serta (3) Keamanan Siber & Internet of Things (Cyber Security & IoT).', 'Akademik & Kurikulum', 2],
            ['Apakah lulusan SMK non-TKJ/RPL atau SMA IPS dapat mendaftar di Teknik Informatika?', 'Sangat bisa. Kurikulum semester 1 dan 2 dirancang secara sistematis dari fondasi algoritma, logika pemrograman dasar, serta dibantu program matrikulasi dan study club HMIF sehingga mahasiswa dari berbagai latar jurusan dapat mengikuti dengan baik.', 'PMB & Pendaftaran', 3],
            ['Apakah tersedia beasiswa KIP-Kuliah dan keringanan cicilan biaya kuliah?', 'Ya, UMMI menyediakan kuota Beasiswa KIP-Kuliah, Beasiswa Prestasi Akademik/Non-Akademik, Beasiswa Tahfidz Qur\'an, serta Beasiswa Kader Muhammadiyah. Selain itu pembayaran UKT dapat diangsur secara bertahap melalui Virtual Account.', 'Biaya & Beasiswa', 4],
            ['Apakah mahasiswa bisa lulus tanpa skripsi konvensional?', 'Ya! Sesuai pedoman tugas akhir terbaru FST UMMI, mahasiswa yang berhasil mempublikasikan hasil risetnya sebagai penulis pertama pada jurnal nasional terakreditasi SINTA 1–2 atau jurnal internasional bereputasi dapat mengajukan skema ekuivalensi tugas akhir.', 'Akademik & Kurikulum', 5],
            ['Bagaimana peluang magang industri dan program Kampus Merdeka (MBKM)?', 'Prodi TI UMMI memiliki lebih dari 45 mitra industri dan pemerintah serta mendukung penuh konversi hingga 20 SKS bagi mahasiswa yang lolos program MSIB, Bangkit Academy, Studi Independen, maupun magang industri mandiri.', 'Karir & MBKM', 6],
        ];
        foreach ($faqs as [$q, $a, $cat, $order]) {
            Faq::create([
                'question' => $q,
                'answer' => $a,
                'category' => $cat,
                'sort_order' => $order,
                'is_active' => true,
            ]);
        }

        // 15. Pesan Kontak Masuk & Peminat PMB
        ContactMessage::query()->delete();
        ContactMessage::create([
            'name' => 'Rizwan Hakim (SMKN 1 Kota Sukabumi)',
            'email' => 'rizwan.hakim@gmail.com',
            'phone' => '085722334455',
            'subject' => 'Kunjungan Industri & Sosialisasi Prodi TI',
            'message' => 'Assalamualaikum Admin Prodi TI UMMI, kami dari jurusan PPLG SMKN 1 Kota Sukabumi ingin menanyakan prosedur pengajuan kunjungan edukasi siswa ke Laboratorium Komputer FST UMMI pada bulan depan.',
            'status' => 'unread',
            'ip_address' => '127.0.0.1',
        ]);
        ContactMessage::create([
            'name' => 'PT Kreasi Digital Priangan',
            'email' => 'hrd@kreasipriangan.co.id',
            'phone' => '081220033445',
            'subject' => 'Penawaran Kerjasama Magang Mahasiswa & Rekrutmen',
            'message' => 'Selamat pagi Bapak/Ibu Kaprodi Teknik Informatika UMMI, perusahaan kami membuka 6 kuota magang posisi Laravel Backend & QA Engineer untuk mahasiswa semester 7. Mohon arahan untuk pengiriman draf MoU.',
            'status' => 'unread',
            'ip_address' => '127.0.0.1',
        ]);
        ContactMessage::create([
            'name' => 'Aldiansyah Saputra',
            'email' => 'aldi.saputra99@yahoo.com',
            'phone' => '081394556677',
            'subject' => 'Konversi SKS Lulusan D3 Manajemen Informatika',
            'message' => 'Saya lulusan D3 Manajemen Informatika tahun 2023 dan saat ini sudah bekerja di Sukabumi. Apakah masih dibuka pendaftaran jalur RPL / Kelas Karyawan untuk semester depan?',
            'status' => 'replied',
            'admin_notes' => 'Sudah dijelaskan via email & WhatsApp mengenai syarat transkrip konversi RPL.',
            'read_at' => now()->subDay(),
            'ip_address' => '127.0.0.1',
        ]);

        AdmissionInquiry::query()->delete();
        AdmissionInquiry::create([
            'first_name' => 'Salma',
            'last_name' => 'Azzahra Putri',
            'email' => 'salma.azzahra@gmail.com',
            'phone' => '085811223344',
            'birth_date' => '2008-04-12',
            'origin_school' => 'SMAN 3 Kota Sukabumi',
            'city' => 'Kota Sukabumi',
            'postal_code' => '43114',
            'address' => 'Jl. Ciaul Pasir No. 18, Cikole',
            'program_interest' => 'Kecerdasan Buatan & Sains Data (AI & Data Science)',
            'message' => 'Ingin berkonsultasi mengenai pendaftaran jalur prestasi rapor dan persyaratan beasiswa unggulan.',
            'status' => 'baru',
        ]);
        AdmissionInquiry::create([
            'first_name' => 'Bagas',
            'last_name' => 'Kurniawan',
            'email' => 'bagas.dev@gmail.com',
            'phone' => '081298765432',
            'birth_date' => '2007-11-05',
            'origin_school' => 'SMKN 2 Kota Sukabumi',
            'city' => 'Kabupaten Sukabumi',
            'postal_code' => '43152',
            'address' => 'Cisaat, Sukabumi',
            'program_interest' => 'Rekayasa Perangkat Lunak & Cloud Engineering',
            'message' => 'Saya memiliki sertifikat juara 2 LKS Web Technologies tingkat kabupaten, apakah bisa dilampirkan untuk jalur prestasi?',
            'status' => 'baru',
        ]);
        AdmissionInquiry::create([
            'first_name' => 'Yusuf',
            'last_name' => 'Hidayatullah',
            'email' => 'yusuf.hidayat@company.id',
            'phone' => '081312349876',
            'birth_date' => '1999-06-21',
            'origin_school' => 'Politeknik Sukabumi (D3 Teknik Komputer)',
            'city' => 'Kota Sukabumi',
            'postal_code' => '43111',
            'address' => 'Gunungpuyuh, Kota Sukabumi',
            'program_interest' => 'Program Kelas Karyawan & Rekognisi Pembelajaran Lampau (RPL)',
            'message' => 'Mohon informasi simulasi konversi mata kuliah D3 ke S1 Teknik Informatika.',
            'status' => 'dihubungi',
            'admin_notes' => 'Telah dijadwalkan asesmen transkrip dengan Sekprodi.',
        ]);

        // 16. Log Aktivitas Awal
        ActivityLog::query()->delete();
        ActivityLog::create([
            'user_id' => $superadmin->id,
            'action' => 'update',
            'module' => 'Profil Prodi',
            'subject_title' => 'Program Studi Teknik Informatika UMMI',
            'description' => 'Memperbarui data akreditasi LAM INFOKOM dan statistik sivitas akademika.',
            'ip_address' => '127.0.0.1',
        ]);
        ActivityLog::create([
            'user_id' => $kaprodiUser->id,
            'action' => 'create',
            'module' => 'Berita & Pengumuman',
            'subject_title' => 'Prodi Teknik Informatika UMMI Perkuat Implementasi Kurikulum OBE',
            'description' => 'Mempublikasikan berita akademik penguatan kurikulum OBE terintegrasi sertifikasi.',
            'ip_address' => '127.0.0.1',
        ]);
        ActivityLog::create([
            'user_id' => $dosenUser->id,
            'action' => 'create',
            'module' => 'Penelitian',
            'subject_title' => 'Deteksi Dini Penyakit Tanaman Padi Berbasis Lightweight CNN',
            'description' => 'Menambahkan publikasi penelitian hibah Kemdiktisaintek tahun 2026.',
            'ip_address' => '127.0.0.1',
        ]);
    }

    private function generateMinimalPdf(string $title, string $docNumber, string $description): string
    {
        $safeTitle = preg_replace('/[^A-Za-z0-9 \-.,\/()]/', '', $title);
        $safeNum = preg_replace('/[^A-Za-z0-9 \-.,\/()]/', '', $docNumber);
        $safeDesc = substr(preg_replace('/[^A-Za-z0-9 \-.,\/()]/', '', $description), 0, 110);

        $stream = "BT /F1 16 Tf 50 760 Td (PROGRAM STUDI TEKNIK INFORMATIKA - UMMI) Tj "
            . "/F1 11 Tf 0 -24 Td (Fakultas Sains dan Teknologi - Universitas Muhammadiyah Sukabumi) Tj "
            . "0 -35 Td (Judul Dokumen: {$safeTitle}) Tj "
            . "0 -20 Td (Nomor Dokumen: {$safeNum}) Tj "
            . "0 -28 Td ({$safeDesc}) Tj "
            . "0 -35 Td (Dokumen resmi diunduh dari Portal Sistem Informasi Prodi TI UMMI.) Tj ET";

        $len = strlen($stream);

        return "%PDF-1.4\n"
            . "1 0 obj << /Type /Catalog /Pages 2 0 R >> endobj\n"
            . "2 0 obj << /Type /Pages /Kids [3 0 R] /Count 1 >> endobj\n"
            . "3 0 obj << /Type /Page /Parent 2 0 R /MediaBox [0 0 595 842] /Contents 4 0 R /Resources << /Font << /F1 5 0 R >> >> >> endobj\n"
            . "4 0 obj << /Length {$len} >> stream\n{$stream}\nendstream endobj\n"
            . "5 0 obj << /Type /Font /Subtype /Type1 /BaseFont /Helvetica >> endobj\n"
            . "xref\n0 6\n0000000000 65535 f \n0000000009 00000 n \n0000000058 00000 n \n0000000115 00000 n \n0000000241 00000 n \n0000000999 00000 n \n"
            . "trailer << /Size 6 /Root 1 0 R >>\nstartxref\n1070\n%%EOF";
    }
}
