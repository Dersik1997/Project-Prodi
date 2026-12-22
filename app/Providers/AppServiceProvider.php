<?php

namespace App\Providers;

use App\Models\AdmissionInquiry;
use App\Models\ContactMessage;
use App\Models\Post;
use App\Models\PostComment;
use App\Models\ProdiProfile;
use App\Models\Program;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Throwable;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Paginator::useBootstrapFive();

        View::composer('*', function ($view) {
            static $shared = null;

            if ($shared === null) {
                try {
                    if (Schema::hasTable('prodi_profiles')) {
                        $shared = [
                            'prodi' => ProdiProfile::current(),
                            'navPrograms' => Program::query()->where('is_active', true)->orderBy('sort_order')->limit(5)->get(),
                            'sidemenuPosts' => Post::query()->where('status', 'published')->latest('published_at')->limit(3)->get(),
                            'unreadMessagesCount' => ContactMessage::query()->where('status', 'unread')->count(),
                            'newAdmissionsCount' => AdmissionInquiry::query()->where('status', 'baru')->count(),
                            'pendingCommentsCount' => PostComment::query()->where('is_approved', false)->count(),
                        ];
                    }
                } catch (Throwable) {
                    $shared = null;
                }

                if ($shared === null) {
                    $shared = [
                        'prodi' => new ProdiProfile([
                            'name' => 'Program Studi Teknik Informatika',
                            'short_name' => 'Teknik Informatika UMMI',
                            'faculty' => 'Fakultas Sains dan Teknologi',
                            'university' => 'Universitas Muhammadiyah Sukabumi',
                            'accreditation' => 'Baik Sekali',
                            'address' => 'Jalan R. Syamsudin, S.H. No. 50 Kota Sukabumi 43113',
                            'email' => 'ti@ummi.ac.id',
                            'phone' => '081280408246',
                            'missions' => [],
                            'goals' => [],
                        ]),
                        'navPrograms' => collect(),
                        'sidemenuPosts' => collect(),
                        'unreadMessagesCount' => 0,
                        'newAdmissionsCount' => 0,
                        'pendingCommentsCount' => 0,
                    ];
                }
            }

            foreach ($shared as $key => $value) {
                if (! array_key_exists($key, $view->getData())) {
                    $view->with($key, $value);
                }
            }
        });
    }
}
