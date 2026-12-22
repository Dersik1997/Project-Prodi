<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Profil & Pengaturan Utama Program Studi
        Schema::create('prodi_profiles', function (Blueprint $table) {
            $table->id();
            $table->string('name')->default('Program Studi Teknik Informatika');
            $table->string('short_name')->default('Teknik Informatika UMMI');
            $table->string('code', 20)->default('55201');
            $table->string('degree')->default('S1 - Sarjana Komputer (S.Kom.)');
            $table->string('faculty')->default('Fakultas Sains dan Teknologi');
            $table->string('university')->default('Universitas Muhammadiyah Sukabumi');
            $table->string('accreditation', 50)->default('Baik Sekali');
            $table->string('accreditation_number')->nullable();
            $table->unsignedSmallInteger('established_year')->default(2003);

            $table->string('tagline')->nullable();
            $table->text('short_description')->nullable();
            $table->string('about_title')->nullable();
            $table->longText('about_description')->nullable();
            $table->text('vision')->nullable();
            $table->json('missions')->nullable();
            $table->json('goals')->nullable();

            $table->string('kaprodi_name')->nullable();
            $table->string('kaprodi_title')->nullable();
            $table->string('kaprodi_photo')->nullable();
            $table->text('kaprodi_message')->nullable();

            $table->string('address')->nullable();
            $table->string('city')->default('Kota Sukabumi');
            $table->string('postal_code', 15)->default('43113');
            $table->string('email')->nullable();
            $table->string('phone', 40)->nullable();
            $table->string('whatsapp', 40)->nullable();
            $table->text('map_embed_url')->nullable();
            $table->string('youtube_profile_url')->nullable();

            $table->string('instagram_url')->nullable();
            $table->string('facebook_url')->nullable();
            $table->string('youtube_url')->nullable();
            $table->string('linkedin_url')->nullable();

            $table->unsignedInteger('stat_students')->default(640);
            $table->unsignedInteger('stat_lecturers')->default(18);
            $table->unsignedInteger('stat_alumni')->default(1450);
            $table->unsignedInteger('stat_partners')->default(45);
            $table->timestamps();
        });

        // 2. Hero Slider Beranda
        Schema::create('hero_slides', function (Blueprint $table) {
            $table->id();
            $table->string('subtitle')->nullable();
            $table->string('title');
            $table->text('description')->nullable();
            $table->string('background_image')->default('assets/img/hero/ummi-campus.jpg');
            $table->string('primary_button_text')->nullable();
            $table->string('primary_button_url')->nullable();
            $table->string('secondary_button_text')->nullable();
            $table->string('secondary_button_url')->nullable();
            $table->string('video_url')->nullable();
            $table->unsignedSmallInteger('sort_order')->default(1);
            $table->boolean('is_active')->default(true)->index();
            $table->timestamps();
        });

        // 3. Dosen, Tenaga Pendidik & Pejabat Struktural
        Schema::create('lecturers', function (Blueprint $table) {
            $table->id();
            $table->string('nidn', 30)->nullable()->index();
            $table->string('nip', 40)->nullable();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('structural_position')->nullable();
            $table->string('functional_position')->nullable();
            $table->string('expertise')->nullable();
            $table->string('education')->nullable();
            $table->string('email')->nullable();
            $table->string('phone', 35)->nullable();
            $table->string('office_room')->nullable();
            $table->string('photo')->nullable();
            $table->longText('bio')->nullable();
            $table->json('courses_taught')->nullable();
            $table->string('sinta_url')->nullable();
            $table->string('scholar_url')->nullable();
            $table->string('linkedin_url')->nullable();
            $table->unsignedInteger('publications_count')->default(0);
            $table->unsignedInteger('research_count')->default(0);
            $table->unsignedInteger('abdimas_count')->default(0);
            $table->unsignedSmallInteger('sort_order')->default(1);
            $table->boolean('is_structural')->default(false)->index();
            $table->boolean('is_active')->default(true)->index();
            $table->timestamps();
        });

        // 4. Program Akademik & Bidang Konsentrasi
        Schema::create('programs', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('category', 80)->default('Konsentrasi Utama');
            $table->string('degree_level', 80)->default('S1 - Sarjana Komputer');
            $table->string('duration', 60)->default('8 Semester (4 Tahun)');
            $table->unsignedSmallInteger('credits')->default(144);
            $table->string('language', 80)->default('Bahasa Indonesia & Inggris');
            $table->unsignedSmallInteger('quota')->default(120);
            $table->string('tuition_info')->nullable();
            $table->string('image')->nullable();
            $table->string('banner_image')->nullable();
            $table->text('excerpt')->nullable();
            $table->longText('description')->nullable();
            $table->json('career_prospects')->nullable();
            $table->json('learning_outcomes')->nullable();
            $table->boolean('is_featured')->default(true);
            $table->unsignedSmallInteger('sort_order')->default(1);
            $table->boolean('is_active')->default(true)->index();
            $table->timestamps();
        });

        // 5. Kurikulum & Mata Kuliah (Semester 1 - 8)
        Schema::create('curriculums', function (Blueprint $table) {
            $table->id();
            $table->string('code', 25)->unique();
            $table->string('name');
            $table->unsignedTinyInteger('semester')->index();
            $table->unsignedTinyInteger('credits_theory')->default(2);
            $table->unsignedTinyInteger('credits_lab')->default(1);
            $table->unsignedTinyInteger('total_credits')->default(3);
            $table->string('category', 80)->default('Wajib Prodi')->index();
            $table->foreignId('program_id')->nullable()->constrained('programs')->nullOnDelete();
            $table->foreignId('lecturer_id')->nullable()->constrained('lecturers')->nullOnDelete();
            $table->text('description')->nullable();
            $table->string('rps_file')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // 6. Penelitian, Riset & Publikasi Jurnal
        Schema::create('researches', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->foreignId('lecturer_id')->nullable()->constrained('lecturers')->nullOnDelete();
            $table->string('lead_researcher');
            $table->string('team_members')->nullable();
            $table->string('category', 80)->default('Hibah Kemdiktisaintek')->index();
            $table->unsignedSmallInteger('year')->index();
            $table->string('funding_source')->nullable();
            $table->unsignedBigInteger('funding_amount')->nullable();
            $table->string('journal_name')->nullable();
            $table->string('publication_url')->nullable();
            $table->string('image')->nullable();
            $table->text('abstract')->nullable();
            $table->longText('content')->nullable();
            $table->string('status', 30)->default('published')->index(); // published, ongoing, draft
            $table->boolean('is_featured')->default(false);
            $table->timestamps();
        });

        // 7. Pengabdian Masyarakat (PkM) & Agenda Acara
        Schema::create('events', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('type', 30)->default('agenda')->index(); // agenda, pengabdian
            $table->string('category_label', 80)->default('Seminar & Workshop');
            $table->date('event_date')->index();
            $table->date('end_date')->nullable();
            $table->string('time_range', 60)->nullable();
            $table->string('location')->nullable();
            $table->string('organizer')->default('Prodi Teknik Informatika UMMI');
            $table->string('speaker')->nullable();
            $table->string('image')->nullable();
            $table->text('excerpt')->nullable();
            $table->longText('content')->nullable();
            $table->string('registration_url')->nullable();
            $table->boolean('is_featured')->default(true);
            $table->string('status', 30)->default('upcoming')->index(); // upcoming, completed, draft
            $table->timestamps();
        });

        // 8. Kategori Berita & Artikel
        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('description')->nullable();
            $table->string('icon')->default('assets/img/icon/sidebar-cat1.svg');
            $table->unsignedSmallInteger('sort_order')->default(1);
            $table->timestamps();
        });

        // 9. Berita, Artikel & Pengumuman
        Schema::create('posts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->nullable()->constrained('categories')->nullOnDelete();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('author_name')->default('Admin Prodi TI');
            $table->string('title');
            $table->string('slug')->unique();
            $table->text('excerpt')->nullable();
            $table->longText('content');
            $table->string('image')->nullable();
            $table->string('video_url')->nullable();
            $table->string('tags')->nullable();
            $table->unsignedInteger('views_count')->default(0);
            $table->boolean('is_featured')->default(false);
            $table->string('status', 30)->default('published')->index(); // published, draft
            $table->timestamp('published_at')->nullable()->index();
            $table->timestamps();
        });

        // 10. Komentar Berita
        Schema::create('post_comments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('post_id')->constrained('posts')->cascadeOnDelete();
            $table->string('name');
            $table->string('email');
            $table->string('website')->nullable();
            $table->text('comment');
            $table->boolean('is_approved')->default(true)->index();
            $table->timestamps();
        });

        // 11. Fasilitas Kampus & Laboratorium
        Schema::create('facilities', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('category', 80)->default('Laboratorium');
            $table->string('location')->nullable();
            $table->string('capacity', 60)->nullable();
            $table->string('image')->nullable();
            $table->text('description')->nullable();
            $table->json('features')->nullable();
            $table->unsignedSmallInteger('sort_order')->default(1);
            $table->boolean('is_active')->default(true)->index();
            $table->timestamps();
        });

        // 12. Direktori Alumni & Kisah Mahasiswa (Testimoni)
        Schema::create('alumni_profiles', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('nim', 30)->nullable();
            $table->unsignedSmallInteger('graduation_year')->nullable();
            $table->string('job_title')->nullable();
            $table->string('company')->nullable();
            $table->string('photo')->nullable();
            $table->text('testimonial');
            $table->decimal('rating', 2, 1)->default(5.0);
            $table->string('linkedin_url')->nullable();
            $table->string('category', 30)->default('alumni')->index(); // alumni, mahasiswa
            $table->boolean('is_featured')->default(true);
            $table->boolean('is_active')->default(true)->index();
            $table->timestamps();
        });

        // 13. Berkas Unduhan, Formulir, Pedoman & SK Akreditasi
        Schema::create('documents', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('document_number')->nullable();
            $table->string('category', 50)->default('pedoman')->index(); // pedoman, formulir, akreditasi, kurikulum
            $table->text('description')->nullable();
            $table->string('file_path')->nullable();
            $table->string('external_url')->nullable();
            $table->string('file_type', 20)->default('PDF');
            $table->string('file_size', 30)->default('1.2 MB');
            $table->unsignedSmallInteger('published_year')->default(2025);
            $table->unsignedInteger('download_count')->default(0);
            $table->boolean('is_active')->default(true)->index();
            $table->timestamps();
        });

        // 14. Biaya Pendidikan & Skema Beasiswa
        Schema::create('tuition_packages', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('subtitle')->nullable();
            $table->string('fee_range');
            $table->string('period_label')->default('per semester');
            $table->string('image')->nullable();
            $table->json('scholarships')->nullable();
            $table->json('additional_costs')->nullable();
            $table->json('payment_options')->nullable();
            $table->unsignedSmallInteger('sort_order')->default(1);
            $table->boolean('is_active')->default(true)->index();
            $table->timestamps();
        });

        // 15. Tanya Jawab (FAQ)
        Schema::create('faqs', function (Blueprint $table) {
            $table->id();
            $table->string('question');
            $table->text('answer');
            $table->string('category', 80)->default('Umum & PMB')->index();
            $table->unsignedSmallInteger('sort_order')->default(1);
            $table->boolean('is_active')->default(true)->index();
            $table->timestamps();
        });

        // 16. Pesan Kontak Masuk
        Schema::create('contact_messages', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email');
            $table->string('phone', 35)->nullable();
            $table->string('subject')->nullable();
            $table->text('message');
            $table->string('status', 30)->default('unread')->index(); // unread, read, replied
            $table->text('admin_notes')->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->timestamp('read_at')->nullable();
            $table->timestamps();
        });

        // 17. Peminat / Konsultasi Pendaftaran Mahasiswa Baru (PMB)
        Schema::create('admission_inquiries', function (Blueprint $table) {
            $table->id();
            $table->string('first_name');
            $table->string('last_name')->nullable();
            $table->string('email');
            $table->string('phone', 35);
            $table->date('birth_date')->nullable();
            $table->string('origin_school')->nullable();
            $table->string('city')->nullable();
            $table->string('postal_code', 20)->nullable();
            $table->string('address')->nullable();
            $table->string('program_interest')->nullable();
            $table->text('message')->nullable();
            $table->string('status', 30)->default('baru')->index(); // baru, dihubungi, terdaftar, arsip
            $table->text('admin_notes')->nullable();
            $table->timestamps();
        });

        // 18. Log Aktivitas Admin (Audit Trail)
        Schema::create('activity_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('action', 40)->index(); // create, update, delete, login, status
            $table->string('module', 60)->index();
            $table->string('subject_title')->nullable();
            $table->text('description');
            $table->string('ip_address', 45)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('activity_logs');
        Schema::dropIfExists('admission_inquiries');
        Schema::dropIfExists('contact_messages');
        Schema::dropIfExists('faqs');
        Schema::dropIfExists('tuition_packages');
        Schema::dropIfExists('documents');
        Schema::dropIfExists('alumni_profiles');
        Schema::dropIfExists('facilities');
        Schema::dropIfExists('post_comments');
        Schema::dropIfExists('posts');
        Schema::dropIfExists('categories');
        Schema::dropIfExists('events');
        Schema::dropIfExists('researches');
        Schema::dropIfExists('curriculums');
        Schema::dropIfExists('programs');
        Schema::dropIfExists('lecturers');
        Schema::dropIfExists('hero_slides');
        Schema::dropIfExists('prodi_profiles');
    }
};
