<?php

namespace Tests\Feature;

use App\Models\Document;
use App\Models\Event;
use App\Models\Lecturer;
use App\Models\Post;
use App\Models\Program;
use App\Models\Research;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProdiSystemTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_all_public_frontend_pages_and_details_render_successfully(): void
    {
        $publicRoutes = [
            route('home'),
            route('about'),
            route('organization'),
            route('facilities.index'),
            route('lecturers.index'),
            route('lecturers.show', Lecturer::firstOrFail()->slug),
            route('programs.index'),
            route('programs.show', Program::firstOrFail()->slug),
            route('curriculum'),
            route('researches.index'),
            route('researches.show', Research::firstOrFail()->slug),
            route('pengabdian.index'),
            route('events.index'),
            route('events.show', Event::firstOrFail()->slug),
            route('posts.index'),
            route('posts.show', Post::firstOrFail()->slug),
            route('documents.index'),
            route('alumni.index'),
            route('tuition.index'),
            route('faq.index'),
            route('contact.index'),
            route('login'),
        ];

        foreach ($publicRoutes as $url) {
            $this->get($url)->assertStatus(200);
        }

        // Legacy .html redirect compatibility
        $this->get('/about.html')->assertRedirect(route('about'));
        $this->get('/faculty.html')->assertRedirect(route('lecturers.index'));
    }

    public function test_public_forms_and_document_download_work_end_to_end(): void
    {
        // Reject contact submission without valid CAPTCHA
        $this->post(route('contact.store'), [
            'name' => 'Penguji Bot',
            'email' => 'bot@example.com',
            'message' => 'Spam',
            'captcha' => 'WRONG',
        ])->assertSessionHasErrors('captcha');

        // Reject invalid phone format (must start with 08 and be 10-15 digits)
        $this->post(route('contact.store'), [
            'name' => 'Penguji Format',
            'email' => 'format@example.com',
            'phone' => '62812345',
            'message' => 'Tes format nomor',
            'captcha' => 'ABC23',
        ])->assertSessionHasErrors('phone');

        // Valid CAPTCHA & XSS sanitization
        $this->withSession([
            'contact_captcha_hash' => \Illuminate\Support\Facades\Hash::make('ABC23'),
            'contact_captcha_at' => now()->timestamp,
        ])->post(route('contact.store'), [
            'name' => '<script>alert(1)</script>Penguji Sistem',
            'email' => 'penguji@example.com',
            'phone' => '08123456789',
            'subject' => 'Pertanyaan Kurikulum',
            'message' => '<b>Mohon</b> info pendaftaran mahasiswa baru.',
            'captcha' => 'abc23',
        ])->assertRedirect();

        $this->assertDatabaseHas('contact_messages', [
            'name' => 'alert(1)Penguji Sistem',
            'email' => 'penguji@example.com',
            'message' => 'Mohon info pendaftaran mahasiswa baru.',
            'status' => 'unread',
        ]);

        $this->post(route('admission.store'), [
            'first_name' => 'Fikri',
            'last_name' => 'Ramadhan',
            'email' => 'fikri@example.com',
            'phone' => '085711112222',
            'origin_school' => 'SMAN 1 Sukabumi',
            'program_interest' => 'Rekayasa Perangkat Lunak & Cloud Engineering',
        ])->assertRedirect();

        $this->assertDatabaseHas('admission_inquiries', [
            'email' => 'fikri@example.com',
            'status' => 'baru',
        ]);

        $post = Post::firstOrFail();
        $this->post(route('posts.comments.store', $post), [
            'name' => 'Mahasiswa TI',
            'email' => 'mhs@ummi.ac.id',
            'comment' => 'Artikel sangat bermanfaat!',
        ])->assertRedirect();

        $this->assertDatabaseHas('post_comments', [
            'post_id' => $post->id,
            'email' => 'mhs@ummi.ac.id',
        ]);

        $doc = Document::firstOrFail();
        $initialCount = $doc->download_count;
        $this->get(route('documents.download', $doc))->assertStatus(200);
        $this->assertEquals($initialCount + 1, $doc->fresh()->download_count);
    }

    public function test_authentication_and_all_dashboard_modules_and_crud_work(): void
    {
        // Guest is redirected to login
        $this->get(route('dashboard.index'))->assertRedirect(route('login'));

        // Login via AuthController
        $this->post(route('login.attempt'), [
            'email' => 'informatika@ummi.ac.id',
            'password' => 'TI@ummi1306',
        ])->assertRedirect(route('dashboard.index'));

        $admin = User::where('email', 'informatika@ummi.ac.id')->firstOrFail();
        $this->actingAs($admin);

        $dashboardIndexPages = [
            route('dashboard.index'),
            route('dashboard.account.edit'),
            route('dashboard.profile.edit'),
            route('dashboard.sliders.index'),
            route('dashboard.sliders.create'),
            route('dashboard.lecturers.index'),
            route('dashboard.lecturers.create'),
            route('dashboard.programs.index'),
            route('dashboard.programs.create'),
            route('dashboard.curriculums.index'),
            route('dashboard.curriculums.create'),
            route('dashboard.researches.index'),
            route('dashboard.researches.create'),
            route('dashboard.events.index'),
            route('dashboard.events.create'),
            route('dashboard.posts.index'),
            route('dashboard.posts.create'),
            route('dashboard.facilities.index'),
            route('dashboard.facilities.create'),
            route('dashboard.alumni.index'),
            route('dashboard.alumni.create'),
            route('dashboard.documents.index'),
            route('dashboard.documents.create'),
            route('dashboard.tuitions.index'),
            route('dashboard.tuitions.create'),
            route('dashboard.faqs.index'),
            route('dashboard.faqs.create'),
            route('dashboard.messages.index'),
            route('dashboard.admissions.index'),
            route('dashboard.users.index'),
            route('dashboard.users.create'),
            route('dashboard.activities.index'),
        ];

        foreach ($dashboardIndexPages as $pageUrl) {
            $this->get($pageUrl)->assertStatus(200);
        }

        // Test CRUD creation of a new curriculum course & news post
        $this->post(route('dashboard.curriculums.store'), [
            'code' => 'TIF999',
            'name' => 'Rekayasa Sistem Terdistribusi Lanjut',
            'semester' => 6,
            'credits_theory' => 2,
            'credits_lab' => 1,
            'category' => 'Peminatan RPL',
            'description' => 'Konsensus terdistribusi dan replikasi data.',
            'is_active' => '1',
        ])->assertRedirect(route('dashboard.curriculums.index'));

        $this->assertDatabaseHas('curriculums', [
            'code' => 'TIF999',
            'total_credits' => 3,
        ]);

        $this->post(route('dashboard.posts.store'), [
            'title' => 'Pengumuman Uji Kompetensi Mahasiswa TI UMMI',
            'author_name' => 'Admin Prodi TI',
            'excerpt' => 'Pelaksanaan sertifikasi BNSP gelombang II.',
            'content' => 'Seluruh mahasiswa semester akhir diharapkan mendaftar melalui sekretariat.',
            'status' => 'published',
            'is_featured' => '1',
        ])->assertRedirect(route('dashboard.posts.index'));

        $this->assertDatabaseHas('posts', [
            'title' => 'Pengumuman Uji Kompetensi Mahasiswa TI UMMI',
        ]);
    }
}
