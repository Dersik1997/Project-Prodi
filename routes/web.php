<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\Dashboard\AlumniController;
use App\Http\Controllers\Dashboard\CurriculumController;
use App\Http\Controllers\Dashboard\DocumentController;
use App\Http\Controllers\Dashboard\EventController;
use App\Http\Controllers\Dashboard\ExportController;
use App\Http\Controllers\Dashboard\FacilityController;
use App\Http\Controllers\Dashboard\FaqController;
use App\Http\Controllers\Dashboard\HeroSlideController;
use App\Http\Controllers\Dashboard\InboxController;
use App\Http\Controllers\Dashboard\LecturerController;
use App\Http\Controllers\Dashboard\OverviewController;
use App\Http\Controllers\Dashboard\PostController;
use App\Http\Controllers\Dashboard\ProdiProfileController;
use App\Http\Controllers\Dashboard\ProgramController;
use App\Http\Controllers\Dashboard\ResearchController;
use App\Http\Controllers\Dashboard\TuitionController;
use App\Http\Controllers\Dashboard\UserController;
use App\Http\Controllers\FrontendController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Halaman Publik Website Program Studi Teknik Informatika UMMI
|--------------------------------------------------------------------------
*/
Route::get('/', [FrontendController::class, 'index'])->name('home');
Route::get('/pencarian', [FrontendController::class, 'search'])->name('search');
Route::get('/profil', [FrontendController::class, 'about'])->name('about');
Route::get('/struktur-organisasi', [FrontendController::class, 'organization'])->name('organization');
Route::get('/fasilitas', [FrontendController::class, 'facilities'])->name('facilities.index');

Route::get('/dosen', [FrontendController::class, 'lecturers'])->name('lecturers.index');
Route::get('/dosen/{slug}', [FrontendController::class, 'lecturerShow'])->name('lecturers.show');

Route::get('/program', [FrontendController::class, 'programs'])->name('programs.index');
Route::get('/program/{slug}', [FrontendController::class, 'programShow'])->name('programs.show');
Route::get('/kurikulum', [FrontendController::class, 'curriculum'])->name('curriculum');

Route::get('/penelitian', [FrontendController::class, 'researches'])->name('researches.index');
Route::get('/penelitian/{slug}', [FrontendController::class, 'researchShow'])->name('researches.show');

Route::get('/pengabdian', [FrontendController::class, 'pengabdian'])->name('pengabdian.index');
Route::get('/agenda', [FrontendController::class, 'events'])->name('events.index');
Route::get('/agenda/{slug}', [FrontendController::class, 'eventShow'])->name('events.show');

Route::get('/berita', [FrontendController::class, 'posts'])->name('posts.index');
Route::get('/berita/{slug}', [FrontendController::class, 'postShow'])->name('posts.show');
Route::post('/berita/{post}/komentar', [FrontendController::class, 'storeComment'])
    ->middleware('throttle:10,1')
    ->name('posts.comments.store');

Route::get('/berkas', [FrontendController::class, 'documents'])->name('documents.index');
Route::get('/berkas/{document}/unduh', [FrontendController::class, 'downloadDocument'])->name('documents.download');

Route::get('/alumni', [FrontendController::class, 'alumni'])->name('alumni.index');
Route::get('/biaya-pendidikan', [FrontendController::class, 'tuition'])->name('tuition.index');
Route::get('/faq', [FrontendController::class, 'faq'])->name('faq.index');

Route::get('/kontak', [FrontendController::class, 'contact'])->name('contact.index');
Route::get('/kontak/captcha', [FrontendController::class, 'contactCaptcha'])
    ->middleware('throttle:30,1')
    ->name('contact.captcha');
Route::post('/kontak', [FrontendController::class, 'storeContact'])
    ->middleware('throttle:5,1')
    ->name('contact.store');
Route::post('/pendaftaran-minat', [FrontendController::class, 'storeAdmission'])
    ->middleware('throttle:10,1')
    ->name('admission.store');

/*
|--------------------------------------------------------------------------
| Autentikasi Portal Kontrol Prodi
|--------------------------------------------------------------------------
*/
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])
    ->middleware('throttle:12,1')
    ->name('login.attempt');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

/*
|--------------------------------------------------------------------------
| Dashboard & Panel Kontrol Program Studi (Protected + RBAC Role Guard)
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->prefix('dashboard')->name('dashboard.')->group(function () {
    Route::get('/', [OverviewController::class, 'index'])->name('index');

    // Profil & Akun Saya (Seluruh Peran)
    Route::get('/akun', [AuthController::class, 'editAccount'])->name('account.edit');
    Route::put('/akun', [AuthController::class, 'updateAccount'])->name('account.update');

    // Modul Akademik Ilmiah & Tridharma (Superadmin, Kaprodi, Admin, Dosen)
    Route::resource('kurikulum', CurriculumController::class)->parameters(['kurikulum' => 'curriculum'])->names('curriculums')->except(['show']);
    Route::resource('penelitian', ResearchController::class)->parameters(['penelitian' => 'research'])->names('researches')->except(['show']);
    Route::resource('agenda', EventController::class)->parameters(['agenda' => 'event'])->names('events')->except(['show']);
    Route::resource('berita', PostController::class)->parameters(['berita' => 'post'])->names('posts')->except(['show']);
    Route::post('/berita-kategori', [PostController::class, 'storeCategory'])->name('posts.categories.store');
    Route::delete('/berita-kategori/{category}', [PostController::class, 'destroyCategory'])->name('posts.categories.destroy');
    Route::patch('/berita-komentar/{comment}/toggle', [PostController::class, 'toggleComment'])->name('posts.comments.toggle');
    Route::delete('/berita-komentar/{comment}', [PostController::class, 'destroyComment'])->name('posts.comments.destroy');
    Route::resource('dokumen', DocumentController::class)->parameters(['dokumen' => 'document'])->names('documents')->except(['show']);

    // Export CSV Kurikulum & Penelitian (Dapat diakses Dosen & Sekretariat)
    Route::get('/export/kurikulum', [ExportController::class, 'curriculums'])->name('export.curriculums');
    Route::get('/export/penelitian', [ExportController::class, 'researches'])->name('export.researches');

    // Modul Sekretariat, SDM & Layanan PMB (Superadmin, Kaprodi, Admin)
    Route::middleware('role:superadmin,kaprodi,admin')->group(function () {
        Route::resource('sliders', HeroSlideController::class)->except(['show']);
        Route::resource('dosen', LecturerController::class)->parameters(['dosen' => 'lecturer'])->names('lecturers')->except(['show']);
        Route::resource('program', ProgramController::class)->parameters(['program' => 'program'])->names('programs')->except(['show']);
        Route::resource('fasilitas', FacilityController::class)->parameters(['fasilitas' => 'facility'])->names('facilities')->except(['show']);
        Route::resource('alumni', AlumniController::class)->parameters(['alumni' => 'alumnus'])->names('alumni')->except(['show']);
        Route::resource('biaya', TuitionController::class)->parameters(['biaya' => 'tuition'])->names('tuitions')->except(['show']);
        Route::resource('faq', FaqController::class)->parameters(['faq' => 'faq'])->names('faqs')->except(['show']);

        Route::get('/pesan', [InboxController::class, 'messages'])->name('messages.index');
        Route::get('/pesan/{message}', [InboxController::class, 'showMessage'])->name('messages.show');
        Route::put('/pesan/{message}', [InboxController::class, 'updateMessage'])->name('messages.update');
        Route::delete('/pesan/{message}', [InboxController::class, 'destroyMessage'])->name('messages.destroy');

        Route::get('/pmb', [InboxController::class, 'admissions'])->name('admissions.index');
        Route::put('/pmb/{admission}', [InboxController::class, 'updateAdmission'])->name('admissions.update');
        Route::delete('/pmb/{admission}', [InboxController::class, 'destroyAdmission'])->name('admissions.destroy');

        Route::get('/export/pmb', [ExportController::class, 'admissions'])->name('export.admissions');
        Route::get('/export/pesan', [ExportController::class, 'messages'])->name('export.messages');
        Route::get('/export/dosen', [ExportController::class, 'lecturers'])->name('export.lecturers');
        Route::get('/export/alumni', [ExportController::class, 'alumni'])->name('export.alumni');
    });

    // Tata Kelola Identitas Prodi & Audit Aktivitas (Superadmin & Kaprodi)
    Route::middleware('role:superadmin,kaprodi')->group(function () {
        Route::get('/profil-prodi', [ProdiProfileController::class, 'edit'])->name('profile.edit');
        Route::put('/profil-prodi', [ProdiProfileController::class, 'update'])->name('profile.update');
        Route::get('/aktivitas', [UserController::class, 'activities'])->name('activities.index');
    });

    // Manajemen Pengguna & Hak Akses (Khusus Superadmin)
    Route::middleware('role:superadmin')->group(function () {
        Route::resource('pengguna', UserController::class)->parameters(['pengguna' => 'user'])->names('users')->except(['show']);
    });
});

// Fallback kompatibilitas link .html lama dari template statis
Route::get('/{page}.html', [FrontendController::class, 'legacyRedirect'])->where('page', '[A-Za-z0-9\-_]+');
