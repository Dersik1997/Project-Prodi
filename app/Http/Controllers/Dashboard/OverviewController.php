<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\AdmissionInquiry;
use App\Models\AlumniProfile;
use App\Models\ContactMessage;
use App\Models\Curriculum;
use App\Models\Document;
use App\Models\Event;
use App\Models\Facility;
use App\Models\Lecturer;
use App\Models\Post;
use App\Models\ProdiProfile;
use App\Models\Program;
use App\Models\Research;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class OverviewController extends Controller
{
    public function index(): View
    {
        $prodi = ProdiProfile::current();

        $metrics = [
            'lecturers_total' => Lecturer::count(),
            'lecturers_active' => Lecturer::where('is_active', true)->count(),
            'lecturers_structural' => Lecturer::where('is_structural', true)->count(),
            'programs_total' => Program::where('is_active', true)->count(),
            'courses_total' => Curriculum::where('is_active', true)->count(),
            'total_sks' => (int) Curriculum::where('is_active', true)->sum('total_credits'),
            'researches_total' => Research::count(),
            'researches_published' => Research::where('status', 'published')->count(),
            'events_agenda' => Event::where('type', 'agenda')->count(),
            'events_pkm' => Event::where('type', 'pengabdian')->count(),
            'posts_published' => Post::where('status', 'published')->count(),
            'posts_views' => (int) Post::sum('views_count'),
            'documents_total' => Document::where('is_active', true)->count(),
            'documents_downloads' => (int) Document::sum('download_count'),
            'facilities_total' => Facility::where('is_active', true)->count(),
            'alumni_total' => AlumniProfile::where('is_active', true)->count(),
            'unread_messages' => ContactMessage::where('status', 'unread')->count(),
            'new_admissions' => AdmissionInquiry::where('status', 'baru')->count(),
        ];

        // Distribusi SKS & Mata Kuliah per Semester (1 - 8)
        $rawSemesters = Curriculum::query()
            ->where('is_active', true)
            ->select('semester', DB::raw('COUNT(*) as courses_count'), DB::raw('SUM(total_credits) as sks_sum'))
            ->groupBy('semester')
            ->pluck('sks_sum', 'semester');

        $rawCourseCounts = Curriculum::query()
            ->where('is_active', true)
            ->select('semester', DB::raw('COUNT(*) as courses_count'))
            ->groupBy('semester')
            ->pluck('courses_count', 'semester');

        $semesterBreakdown = [];
        $maxSemesterSks = 1;
        for ($s = 1; $s <= 8; $s++) {
            $sks = (int) ($rawSemesters[$s] ?? 0);
            $maxSemesterSks = max($maxSemesterSks, $sks);
            $semesterBreakdown[] = [
                'semester' => $s,
                'sks' => $sks,
                'courses' => (int) ($rawCourseCounts[$s] ?? 0),
            ];
        }

        // Distribusi Riset berdasarkan Skema/Kategori
        $researchByCategory = Research::query()
            ->select('category', DB::raw('COUNT(*) as total'))
            ->groupBy('category')
            ->orderByDesc('total')
            ->get();

        $recentMessages = ContactMessage::query()->latest()->limit(4)->get();
        $recentAdmissions = AdmissionInquiry::query()->latest()->limit(4)->get();
        $upcomingEvents = Event::query()->orderBy('event_date', 'desc')->limit(4)->get();
        $popularPosts = Post::query()->with('category')->orderByDesc('views_count')->limit(4)->get();
        $recentLogs = ActivityLog::query()->with('user')->latest()->limit(6)->get();

        return view('dashboard.index', compact(
            'prodi',
            'metrics',
            'semesterBreakdown',
            'maxSemesterSks',
            'researchByCategory',
            'recentMessages',
            'recentAdmissions',
            'upcomingEvents',
            'popularPosts',
            'recentLogs'
        ));
    }
}
