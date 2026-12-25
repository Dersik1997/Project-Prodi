<?php

namespace App\Http\Controllers;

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
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class FrontendController extends Controller
{
    public function index(): View
    {
        return view('frontend.home', [
            'slides' => HeroSlide::where('is_active', true)->orderBy('sort_order')->get(),
            'programs' => Program::where('is_active', true)->orderBy('sort_order')->get(),
            'facilities' => Facility::where('is_active', true)->orderBy('sort_order')->limit(3)->get(),
            'stories' => AlumniProfile::where('is_active', true)->orderByDesc('is_featured')->latest()->get(),
            'events' => Event::where('status', '!=', 'draft')->orderByDesc('event_date')->limit(3)->get(),
            'faqs' => Faq::where('is_active', true)->orderBy('sort_order')->limit(6)->get(),
            'posts' => Post::with('category')->withCount('approvedComments')->where('status', 'published')->latest('published_at')->limit(3)->get(),
            'lecturersCount' => Lecturer::where('is_active', true)->count(),
            'researchesCount' => Research::where('status', '!=', 'draft')->count(),
        ]);
    }

    public function about(): View
    {
        return view('frontend.about', [
            'testimonials' => AlumniProfile::where('is_active', true)->latest()->get(),
            'lecturers' => Lecturer::sortByHierarchy(Lecturer::where('is_active', true)->get())->take(4),
            'facilities' => Facility::where('is_active', true)->orderBy('sort_order')->limit(3)->get(),
        ]);
    }

    public function lecturers(Request $request): View
    {
        $lecturers = Lecturer::query()
            ->where('is_active', true)
            ->when($request->filled('q'), function ($q) use ($request) {
                $term = '%' . trim($request->q) . '%';
                $q->where(fn ($sub) => $sub
                    ->where('name', 'like', $term)
                    ->orWhere('expertise', 'like', $term)
                    ->orWhere('structural_position', 'like', $term));
            })
            ->get();

        $lecturers = Lecturer::sortByHierarchy($lecturers);

        return view('frontend.lecturers', compact('lecturers'));
    }

    public function lecturerShow(string $slug): View
    {
        $lecturer = Lecturer::where('slug', $slug)->where('is_active', true)->firstOrFail();
        $courses = Curriculum::where('lecturer_id', $lecturer->id)->where('is_active', true)->orderBy('semester')->get();
        $researches = Research::where('lecturer_id', $lecturer->id)->where('status', '!=', 'draft')->orderByDesc('year')->get();
        $otherLecturers = Lecturer::where('is_active', true)->where('id', '!=', $lecturer->id)->orderBy('sort_order')->limit(4)->get();

        return view('frontend.lecturer-detail', compact('lecturer', 'courses', 'researches', 'otherLecturers'));
    }

    public function organization(): View
    {
        $structuralLecturers = Lecturer::sortByHierarchy(
            Lecturer::where('is_active', true)->where('is_structural', true)->get()
        );
        $labs = Facility::where('is_active', true)->where('category', 'Laboratorium')->orderBy('sort_order')->get();
        $programs = Program::where('is_active', true)->orderBy('sort_order')->get();

        return view('frontend.organization', compact('structuralLecturers', 'labs', 'programs'));
    }

    public function programs(): View
    {
        $programs = Program::where('is_active', true)->withCount('curriculums')->orderBy('sort_order')->get();
        $faqs = Faq::where('is_active', true)->orderBy('sort_order')->limit(4)->get();

        return view('frontend.programs', compact('programs', 'faqs'));
    }

    public function programShow(string $slug): View
    {
        $program = Program::where('slug', $slug)->where('is_active', true)->firstOrFail();
        $courses = Curriculum::where('program_id', $program->id)->where('is_active', true)->with('lecturer')->orderBy('semester')->get();
        $allPrograms = Program::where('is_active', true)->orderBy('sort_order')->get();

        return view('frontend.program-detail', compact('program', 'courses', 'allPrograms'));
    }

    public function curriculum(Request $request): View
    {
        $courses = Curriculum::query()
            ->where('is_active', true)
            ->with(['lecturer', 'program'])
            ->when($request->filled('q'), function ($q) use ($request) {
                $term = '%' . trim($request->q) . '%';
                $q->where(fn ($sub) => $sub->where('code', 'like', $term)
                    ->orWhere('name', 'like', $term)
                    ->orWhere('english_name', 'like', $term)
                    ->orWhere('knowledge_area', 'like', $term));
            })
            ->when($request->filled('category'), fn ($q) => $q->where('category', $request->category))
            ->when($request->filled('sifat'), fn ($q) => $q->where('course_nature', $request->sifat))
            ->when($request->filled('rumpun'), fn ($q) => $q->where('knowledge_area', $request->rumpun))
            ->orderBy('semester')
            ->orderBy('code')
            ->get();

        $groupedBySemester = $courses->groupBy('semester');
        $programs = Program::where('is_active', true)->orderBy('sort_order')->get();
        $knowledgeAreas = Curriculum::where('is_active', true)
            ->whereNotNull('knowledge_area')
            ->where('knowledge_area', '!=', '')
            ->distinct()
            ->orderBy('knowledge_area')
            ->pluck('knowledge_area');

        $cplPath = database_path('data/kurikulum_cpl.json');
        $cpls = file_exists($cplPath) ? (json_decode(file_get_contents($cplPath), true) ?: []) : [];

        return view('frontend.curriculum', compact('courses', 'groupedBySemester', 'programs', 'knowledgeAreas', 'cpls'));
    }

    public function researches(Request $request): View
    {
        $researches = Research::query()
            ->with('lecturer')
            ->where('status', '!=', 'draft')
            ->when($request->filled('q'), function ($q) use ($request) {
                $term = '%' . trim($request->q) . '%';
                $q->where(fn ($sub) => $sub
                    ->where('title', 'like', $term)
                    ->orWhere('lead_researcher', 'like', $term)
                    ->orWhere('journal_name', 'like', $term));
            })
            ->when($request->filled('category'), fn ($q) => $q->where('category', $request->category))
            ->orderByDesc('year')
            ->latest()
            ->paginate(9)
            ->withQueryString();

        $posts = Post::with('category')->where('status', 'published')->latest('published_at')->limit(3)->get();

        return view('frontend.researches', compact('researches', 'posts'));
    }

    public function researchShow(string $slug): View
    {
        $research = Research::with('lecturer')->where('slug', $slug)->where('status', '!=', 'draft')->firstOrFail();
        $related = Research::where('status', '!=', 'draft')->where('id', '!=', $research->id)->orderByDesc('year')->limit(3)->get();

        return view('frontend.research-detail', compact('research', 'related'));
    }

    public function events(Request $request): View
    {
        return $this->renderEventsPage($request, null);
    }

    public function pengabdian(Request $request): View
    {
        $items = Event::query()
            ->where('type', 'pengabdian')
            ->when($request->filled('q'), function ($q) use ($request) {
                $term = '%' . trim($request->q) . '%';
                $q->where(fn ($sub) => $sub
                    ->where('title', 'like', $term)
                    ->orWhere('location', 'like', $term)
                    ->orWhere('organizer', 'like', $term)
                    ->orWhere('speaker', 'like', $term)
                    ->orWhere('excerpt', 'like', $term));
            })
            ->orderByDesc('event_date')
            ->paginate(9)
            ->withQueryString();

        return view('frontend.pengabdian', compact('items'));
    }

    private function renderEventsPage(Request $request, ?string $forcedType): View
    {
        $activeCategory = $request->input('kategori');

        $events = Event::query()
            ->where('status', '!=', 'draft')
            ->where('type', $forcedType ?: 'agenda')
            ->when($activeCategory, fn ($q) => $q->where('category_label', 'like', '%' . $activeCategory . '%'))
            ->when($request->filled('q'), fn ($q) => $q->where('title', 'like', '%' . trim($request->q) . '%'))
            ->orderByDesc('event_date')
            ->paginate(8)
            ->withQueryString();

        return view('frontend.events', [
            'events' => $events,
            'activeCategory' => $activeCategory,
            'agendaCategories' => ['Kuliah Umum', 'Kuliah Tamu', 'Seminar', 'Workshop', 'Bootcamp'],
        ]);
    }

    public function eventShow(string $slug): View
    {
        $event = Event::where('slug', $slug)->where('status', '!=', 'draft')->firstOrFail();
        $relatedEvents = Event::where('status', '!=', 'draft')->where('id', '!=', $event->id)->orderByDesc('event_date')->limit(3)->get();

        return view('frontend.event-detail', compact('event', 'relatedEvents'));
    }

    public function posts(Request $request): View
    {
        $posts = Post::query()
            ->with('category')
            ->withCount('approvedComments')
            ->where('status', 'published')
            ->when($request->filled('q'), function ($q) use ($request) {
                $term = '%' . trim($request->q) . '%';
                $q->where(fn ($sub) => $sub
                    ->where('title', 'like', $term)
                    ->orWhere('excerpt', 'like', $term)
                    ->orWhere('tags', 'like', $term));
            })
            ->when($request->filled('kategori'), function ($q) use ($request) {
                $q->whereHas('category', fn ($cat) => $cat->where('slug', $request->kategori));
            })
            ->when($request->filled('tag'), fn ($q) => $q->where('tags', 'like', '%' . trim($request->tag) . '%'))
            ->latest('published_at')
            ->paginate(6)
            ->withQueryString();

        $categories = Category::withCount(['posts' => fn ($q) => $q->where('status', 'published')])->orderBy('sort_order')->get();
        $recentPosts = Post::where('status', 'published')->latest('published_at')->limit(4)->get();

        return view('frontend.posts', compact('posts', 'categories', 'recentPosts'));
    }

    public function postShow(string $slug): View
    {
        $post = Post::with(['category', 'approvedComments'])->where('slug', $slug)->where('status', 'published')->firstOrFail();
        $post->increment('views_count');

        $categories = Category::withCount(['posts' => fn ($q) => $q->where('status', 'published')])->orderBy('sort_order')->get();
        $recentPosts = Post::where('status', 'published')->where('id', '!=', $post->id)->latest('published_at')->limit(4)->get();

        return view('frontend.post-detail', compact('post', 'categories', 'recentPosts'));
    }

    public function storeComment(Request $request, Post $post): RedirectResponse
    {
        if ($request->filled('hp_field')) {
            return back()->with('success', 'Terima kasih, komentar Anda telah berhasil dikirim.');
        }

        $clean = static fn (?string $val): ?string => $val === null
            ? null
            : trim((string) preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/u', '', strip_tags($val)));

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:150'],
            'website' => ['nullable', 'url', 'max:200'],
            'comment' => ['required', 'string', 'max:1500'],
        ]);

        PostComment::create([
            'post_id' => $post->id,
            'name' => (string) $clean($validated['name']),
            'email' => trim(strtolower($validated['email'])),
            'website' => $clean($validated['website'] ?? null),
            'comment' => (string) $clean($validated['comment']),
            'is_approved' => true,
        ]);

        return back()->with('success', 'Terima kasih, komentar Anda telah berhasil dikirim.');
    }

    public function documents(Request $request): View
    {
        $documents = Document::query()
            ->where('is_active', true)
            ->when($request->filled('kategori'), fn ($q) => $q->where('category', $request->kategori))
            ->when($request->filled('q'), fn ($q) => $q->where('title', 'like', '%' . trim($request->q) . '%'))
            ->orderBy('category')
            ->latest()
            ->get();

        return view('frontend.documents', [
            'documents' => $documents,
            'activeCategory' => $request->input('kategori'),
        ]);
    }

    public function downloadDocument(Document $document): StreamedResponse|RedirectResponse
    {
        abort_unless($document->is_active, 404);
        $document->increment('download_count');

        if ($document->file_path && ! str_contains($document->file_path, '..')) {
            $publicRoot = realpath(public_path());
            $fullPath = realpath(public_path($document->file_path));
            if ($publicRoot && $fullPath && str_starts_with($fullPath, $publicRoot . DIRECTORY_SEPARATOR) && is_file($fullPath)) {
                $ext = strtolower($document->file_type ?: pathinfo($fullPath, PATHINFO_EXTENSION) ?: 'pdf');
                $ext = preg_replace('/[^a-z0-9]/', '', $ext) ?: 'pdf';
                $mime = $ext === 'pdf' ? 'application/pdf' : 'application/octet-stream';

                return response()->streamDownload(function () use ($fullPath) {
                    readfile($fullPath);
                }, $document->slug . '.' . $ext, [
                    'Content-Type' => $mime,
                    'X-Content-Type-Options' => 'nosniff',
                ]);
            }
        }

        if ($safeExternal = \App\Support\SafeUrl::external($document->external_url)) {
            return redirect()->away($safeExternal);
        }

        return back()->with('error', 'Berkas fisik belum tersedia.');
    }

    public function facilities(): View
    {
        $facilities = Facility::where('is_active', true)->orderBy('sort_order')->get();

        return view('frontend.facilities', compact('facilities'));
    }

    public function alumni(): View
    {
        $alumni = AlumniProfile::where('is_active', true)->latest()->get();
        $events = Event::where('status', '!=', 'draft')->orderByDesc('event_date')->limit(2)->get();
        $posts = Post::with('category')->where('status', 'published')->latest('published_at')->limit(3)->get();

        return view('frontend.alumni', compact('alumni', 'events', 'posts'));
    }

    public function tuition(): View
    {
        $packages = TuitionPackage::where('is_active', true)->orderBy('sort_order')->get();
        $faqs = Faq::where('is_active', true)->orderBy('sort_order')->get();

        return view('frontend.tuition', compact('packages', 'faqs'));
    }

    public function faq(): View
    {
        $faqs = Faq::where('is_active', true)->orderBy('sort_order')->get();

        return view('frontend.faq', compact('faqs'));
    }

    public function contact(): View
    {
        $programs = Program::where('is_active', true)->orderBy('sort_order')->get();

        return view('frontend.contact', compact('programs'));
    }

    public function contactCaptcha(Request $request): Response
    {
        $alphabet = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';
        $code = '';
        for ($i = 0; $i < 5; $i++) {
            $code .= $alphabet[random_int(0, strlen($alphabet) - 1)];
        }

        $request->session()->put([
            'contact_captcha_hash' => Hash::make($code),
            'contact_captcha_at' => now()->timestamp,
        ]);

        $width = 160;
        $height = 48;
        $img = imagecreatetruecolor($width, $height);
        $bg = imagecolorallocate($img, 239, 246, 255);
        imagefilledrectangle($img, 0, 0, $width, $height, $bg);

        $lineBlue = imagecolorallocate($img, 144, 202, 249);
        $dotBlue = imagecolorallocate($img, 33, 150, 243);
        $dotGold = imagecolorallocate($img, 250, 204, 21);
        $textColors = [
            imagecolorallocate($img, 13, 71, 161),
            imagecolorallocate($img, 25, 118, 210),
            imagecolorallocate($img, 8, 25, 51),
        ];

        for ($i = 0; $i < 6; $i++) {
            imageline($img, random_int(0, $width), random_int(0, $height), random_int(0, $width), random_int(0, $height), $lineBlue);
        }
        for ($i = 0; $i < 45; $i++) {
            imagesetpixel($img, random_int(0, $width - 1), random_int(0, $height - 1), $i % 4 === 0 ? $dotGold : $dotBlue);
        }

        for ($i = 0; $i < 5; $i++) {
            $charImg = imagecreatetruecolor(18, 24);
            $charBg = imagecolorallocate($charImg, 239, 246, 255);
            imagefilledrectangle($charImg, 0, 0, 18, 24, $charBg);
            imagecolortransparent($charImg, $charBg);
            $col = $textColors[$i % count($textColors)];
            imagestring($charImg, 5, 4, 4, $code[$i], $col);

            $scaled = imagescale($charImg, 26, 34, IMG_NEAREST_NEIGHBOUR);
            $rotated = imagerotate($scaled, random_int(-14, 14), $charBg);
            imagecopy($img, $rotated, 14 + ($i * 27), random_int(4, 10), 0, 0, imagesx($rotated), imagesy($rotated));

            imagedestroy($charImg);
            imagedestroy($scaled);
            imagedestroy($rotated);
        }

        ob_start();
        imagepng($img);
        $pngData = (string) ob_get_clean();
        imagedestroy($img);

        return response($pngData, 200, [
            'Content-Type' => 'image/png',
            'Cache-Control' => 'no-store, no-cache, must-revalidate, max-age=0',
            'Pragma' => 'no-cache',
        ]);
    }

    public function storeContact(Request $request): RedirectResponse
    {
        if ($request->filled('hp_field')) {
            return back()->with('success', 'Pesan Anda telah diterima oleh Sekretariat Prodi Teknik Informatika UMMI.');
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'email' => ['required', 'email:rfc', 'max:150'],
            'phone' => ['nullable', 'string', 'regex:/^08[0-9]{8,13}$/'],
            'subject' => ['nullable', 'string', 'max:180'],
            'message' => ['required', 'string', 'max:3000'],
            'captcha' => ['required', 'string', 'max:12'],
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'email.required' => 'Alamat email wajib diisi.',
            'email.email' => 'Format alamat email tidak valid.',
            'phone.regex' => 'Nomor Telepon / WhatsApp harus diawali 08 dan terdiri dari 10–15 digit angka (contoh: 081234567890).',
            'message.required' => 'Isi pesan atau pertanyaan wajib ditulis.',
            'captcha.required' => 'Kode keamanan CAPTCHA wajib diisi.',
        ]);

        $captchaHash = (string) $request->session()->pull('contact_captcha_hash', '');
        $captchaAt = (int) $request->session()->pull('contact_captcha_at', 0);
        $isFresh = $captchaAt > 0 && (now()->timestamp - $captchaAt) <= 900;
        $captchaInput = strtoupper(trim($validated['captcha']));

        if (!$isFresh || $captchaHash === '' || !Hash::check($captchaInput, $captchaHash)) {
            return back()
                ->withInput($request->except('captcha'))
                ->withErrors(['captcha' => 'Kode keamanan CAPTCHA salah atau sudah kedaluwarsa. Silakan masukkan kode baru.']);
        }

        $sanitize = static fn (?string $val): ?string => $val === null
            ? null
            : trim((string) preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/u', '', strip_tags($val)));

        ContactMessage::create([
            'name' => (string) $sanitize($validated['name']),
            'email' => trim(strtolower($validated['email'])),
            'phone' => $sanitize($validated['phone'] ?? null),
            'subject' => $sanitize($validated['subject'] ?? null),
            'message' => (string) $sanitize($validated['message']),
            'status' => 'unread',
            'ip_address' => $request->ip(),
        ]);

        return back()->with('success', 'Pesan Anda telah diterima oleh Sekretariat Prodi Teknik Informatika UMMI. Kami akan segera menghubungi Anda.');
    }

    public function storeAdmission(Request $request): RedirectResponse
    {
        if ($request->filled('hp_field')) {
            return back()->with('success', 'Data konsultasi & minat pendaftaran Anda berhasil dikirim!');
        }

        $validated = $request->validate([
            'first_name' => ['required', 'string', 'max:100'],
            'last_name' => ['nullable', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:150'],
            'phone' => ['required', 'string', 'max:35'],
            'birth_date' => ['nullable', 'date'],
            'origin_school' => ['nullable', 'string', 'max:180'],
            'city' => ['nullable', 'string', 'max:120'],
            'postal_code' => ['nullable', 'string', 'max:20'],
            'address' => ['nullable', 'string', 'max:255'],
            'program_interest' => ['nullable', 'string', 'max:180'],
            'message' => ['nullable', 'string', 'max:2000'],
        ]);

        $sanitize = static fn (?string $val): ?string => $val === null
            ? null
            : trim((string) preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/u', '', strip_tags($val)));

        AdmissionInquiry::create([
            'first_name' => (string) $sanitize($validated['first_name']),
            'last_name' => $sanitize($validated['last_name'] ?? null),
            'email' => trim(strtolower($validated['email'])),
            'phone' => (string) $sanitize($validated['phone']),
            'birth_date' => $validated['birth_date'] ?? null,
            'origin_school' => $sanitize($validated['origin_school'] ?? null),
            'city' => $sanitize($validated['city'] ?? null),
            'postal_code' => $sanitize($validated['postal_code'] ?? null),
            'address' => $sanitize($validated['address'] ?? null),
            'program_interest' => $sanitize($validated['program_interest'] ?? null),
            'message' => $sanitize($validated['message'] ?? null),
            'status' => 'baru',
        ]);

        return back()->with('success', 'Pertanyaan & konsultasi minat studi Anda berhasil dikirim! Tim Prodi TI UMMI akan segera menghubungi Anda. Untuk pendaftaran resmi, silakan kunjungi pmb.ummi.ac.id.');
    }

    public function search(Request $request): View
    {
        $query = trim((string) $request->input('q', ''));

        $lecturers = collect();
        $courses = collect();
        $programs = collect();
        $researches = collect();
        $posts = collect();
        $events = collect();
        $documents = collect();

        if ($query !== '') {
            $term = '%' . $query . '%';

            $lecturers = Lecturer::where('is_active', true)
                ->where(fn ($q) => $q
                    ->where('name', 'like', $term)
                    ->orWhere('nidn', 'like', $term)
                    ->orWhere('expertise', 'like', $term)
                    ->orWhere('structural_position', 'like', $term)
                    ->orWhere('functional_position', 'like', $term))
                ->orderBy('sort_order')
                ->limit(12)
                ->get();

            $courses = Curriculum::with(['lecturer', 'program'])
                ->where('is_active', true)
                ->where(fn ($q) => $q
                    ->where('code', 'like', $term)
                    ->orWhere('name', 'like', $term)
                    ->orWhere('category', 'like', $term)
                    ->orWhere('description', 'like', $term))
                ->orderBy('semester')
                ->limit(15)
                ->get();

            $programs = Program::where('is_active', true)
                ->where(fn ($q) => $q
                    ->where('title', 'like', $term)
                    ->orWhere('category', 'like', $term)
                    ->orWhere('excerpt', 'like', $term)
                    ->orWhere('description', 'like', $term))
                ->orderBy('sort_order')
                ->get();

            $researches = Research::where('status', '!=', 'draft')
                ->where(fn ($q) => $q
                    ->where('title', 'like', $term)
                    ->orWhere('lead_researcher', 'like', $term)
                    ->orWhere('journal_name', 'like', $term)
                    ->orWhere('abstract', 'like', $term)
                    ->orWhere('category', 'like', $term))
                ->orderByDesc('year')
                ->limit(10)
                ->get();

            $posts = Post::with('category')
                ->where('status', 'published')
                ->where(fn ($q) => $q
                    ->where('title', 'like', $term)
                    ->orWhere('excerpt', 'like', $term)
                    ->orWhere('content', 'like', $term)
                    ->orWhere('tags', 'like', $term))
                ->latest('published_at')
                ->limit(10)
                ->get();

            $events = Event::where('status', '!=', 'draft')
                ->where(fn ($q) => $q
                    ->where('title', 'like', $term)
                    ->orWhere('excerpt', 'like', $term)
                    ->orWhere('location', 'like', $term)
                    ->orWhere('category_label', 'like', $term))
                ->orderByDesc('event_date')
                ->limit(8)
                ->get();

            $documents = Document::where('is_active', true)
                ->where(fn ($q) => $q
                    ->where('title', 'like', $term)
                    ->orWhere('document_number', 'like', $term)
                    ->orWhere('description', 'like', $term)
                    ->orWhere('category', 'like', $term))
                ->latest()
                ->limit(10)
                ->get();
        }

        $totalResults = $lecturers->count()
            + $courses->count()
            + $programs->count()
            + $researches->count()
            + $posts->count()
            + $events->count()
            + $documents->count();

        return view('frontend.search', compact(
            'query',
            'totalResults',
            'lecturers',
            'courses',
            'programs',
            'researches',
            'posts',
            'events',
            'documents'
        ));
    }

    public function legacyRedirect(string $page): RedirectResponse
    {
        $target = match (strtolower($page)) {
            'index', 'home-university', 'home-university-op', 'home-admission', 'home-courses' => route('home'),
            'about' => route('about'),
            'faculty', 'teacher' => route('lecturers.index'),
            'faculty-details' => route('organization'),
            'teacher-details' => Lecturer::query()->value('slug') ? route('lecturers.show', Lecturer::query()->value('slug')) : route('lecturers.index'),
            'program', 'program-2' => route('programs.index'),
            'program-details' => route('curriculum'),
            'program-details-sidebar' => route('documents.index'),
            'research' => route('researches.index'),
            'research-details', 'service-details' => Research::query()->value('slug') ? route('researches.show', Research::query()->value('slug')) : route('researches.index'),
            'event' => route('events.index'),
            'event-details' => Event::query()->value('slug') ? route('events.show', Event::query()->value('slug')) : route('events.index'),
            'blog' => route('posts.index'),
            'blog-details', 'blog-details-sidebar' => Post::query()->value('slug') ? route('posts.show', Post::query()->value('slug')) : route('posts.index'),
            'campus' => route('facilities.index'),
            'alumni' => route('alumni.index'),
            'pricing' => route('tuition.index'),
            'faq' => route('faq.index'),
            'contact' => route('contact.index'),
            default => route('home'),
        };

        return redirect()->to($target);
    }
}
