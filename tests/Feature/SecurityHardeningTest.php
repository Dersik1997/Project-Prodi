<?php

namespace Tests\Feature;

use App\Models\ContactMessage;
use App\Models\Post;
use App\Models\User;
use App\Support\RichText;
use App\Support\SafeUrl;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class SecurityHardeningTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_security_headers_are_present_on_responses(): void
    {
        $response = $this->get(route('home'));

        $response->assertStatus(200)
            ->assertHeader('X-Frame-Options', 'SAMEORIGIN')
            ->assertHeader('X-Content-Type-Options', 'nosniff')
            ->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin')
            ->assertHeader('X-Permitted-Cross-Domain-Policies', 'none');

        $csp = (string) $response->headers->get('Content-Security-Policy');
        $this->assertStringContainsString("frame-ancestors 'self'", $csp);
        $this->assertStringContainsString("object-src 'none'", $csp);
        $this->assertFalse($response->headers->has('X-Powered-By'));
    }

    public function test_richtext_strips_xss_vectors_and_preserves_safe_markup(): void
    {
        $malicious = '<h2>Judul Aman</h2>'
            . '<script>alert(1)</script>'
            . '<svg onload="alert(2)"><circle /></svg>'
            . '<p onclick="evil()" style="background:url(javascript:alert(3))">Teks</p>'
            . '<a href="&#106;avascript:alert(4)" onmouseover="alert(5)">Klik</a> '
            . '<a href="https://ummi.ac.id">UMMI</a>';

        $rendered = RichText::render($malicious);

        $this->assertStringContainsString('<h2>Judul Aman</h2>', $rendered);
        $this->assertStringContainsString('<p>Teks</p>', $rendered);
        $this->assertStringContainsString('<a>Klik</a>', $rendered);
        $this->assertStringContainsString('href="https://ummi.ac.id"', $rendered);
        $this->assertStringContainsString('rel="noopener noreferrer"', $rendered);
        $this->assertStringNotContainsString('<script', $rendered);
        $this->assertStringNotContainsString('<svg', $rendered);
        $this->assertStringNotContainsString('onclick', $rendered);
        $this->assertStringNotContainsString('onmouseover', $rendered);
        $this->assertStringNotContainsString('javascript:', strtolower($rendered));
    }

    public function test_safe_url_blocks_unsafe_schemes_and_untrusted_embeds(): void
    {
        $this->assertSame('#', SafeUrl::href('javascript:alert(1)'));
        $this->assertSame('#', SafeUrl::href("ja\nvascript:alert(1)"));
        $this->assertSame('https://ummi.ac.id', SafeUrl::href('https://ummi.ac.id'));
        $this->assertSame('/profil', SafeUrl::href('/profil'));
        $this->assertSame('#', SafeUrl::href('//evil.com/phish'));

        $this->assertNull(SafeUrl::external('javascript:alert(1)'));
        $this->assertSame('https://ummi.ac.id', SafeUrl::external('https://ummi.ac.id'));

        $this->assertNull(SafeUrl::mapEmbed('https://evil.com/embed'));
        $this->assertNotNull(SafeUrl::mapEmbed('https://www.google.com/maps/embed?pb=!1m18'));
    }

    public function test_upload_rejects_svg_and_php_payloads(): void
    {
        $admin = User::where('email', 'informatika@ummi.ac.id')->firstOrFail();
        $this->actingAs($admin);

        $phpUpload = UploadedFile::fake()->create('shell.php', 10, 'application/x-httpd-php');
        $this->post(route('dashboard.documents.store'), [
            'title' => 'Malicious Doc',
            'category' => 'pedoman',
            'published_year' => 2026,
            'document_file' => $phpUpload,
        ])->assertSessionHasErrors('document_file');

        $svgUpload = UploadedFile::fake()->create('xss.svg', 5, 'image/svg+xml');
        $this->post(route('dashboard.programs.store'), [
            'title' => 'Test Program SVG',
            'category' => 'Konsentrasi',
            'excerpt' => 'Short',
            'description' => 'Desc',
            'image_file' => $svgUpload,
        ])->assertSessionHasErrors('image_file');
    }

    public function test_csv_export_neutralizes_formula_injection(): void
    {
        $admin = User::where('email', 'informatika@ummi.ac.id')->firstOrFail();
        $this->actingAs($admin);

        ContactMessage::create([
            'name' => '=CMD|\' /C calc\'!A0',
            'email' => 'attacker@example.com',
            'phone' => '+6281234567890',
            'subject' => '@SUM(1+1)',
            'message' => 'Normal text',
            'status' => 'unread',
        ]);

        $response = $this->get(route('dashboard.export.messages'));
        $response->assertStatus(200);
        $csv = $response->streamedContent();

        $this->assertStringContainsString("'=CMD|", $csv);
        $this->assertStringContainsString("'@SUM(1+1)", $csv);
    }

    public function test_rbac_blocks_dosen_from_admin_and_superadmin_modules(): void
    {
        $dosen = User::create([
            'name' => 'Dosen Uji',
            'email' => 'dosen-uji@ummi.ac.id',
            'role' => 'dosen',
            'is_active' => true,
            'password' => 'Dosen@2026!',
        ]);
        $this->actingAs($dosen);

        $this->get(route('dashboard.users.index'))->assertStatus(403);
        $this->get(route('dashboard.profile.edit'))->assertStatus(403);
        $this->get(route('dashboard.messages.index'))->assertStatus(403);
        $this->get(route('dashboard.activities.index'))->assertStatus(403);
        $this->get(route('dashboard.curriculums.index'))->assertStatus(200);
    }

    public function test_public_comments_and_admissions_strip_html_tags(): void
    {
        $post = Post::firstOrFail();
        $this->post(route('posts.comments.store', $post), [
            'name' => '<script>x</script>Budi',
            'email' => 'budi@example.com',
            'comment' => '<img src=x onerror=alert(1)>Komentar bersih.',
        ])->assertRedirect();

        $this->assertDatabaseHas('post_comments', [
            'name' => 'xBudi',
            'comment' => 'Komentar bersih.',
        ]);
    }
}
