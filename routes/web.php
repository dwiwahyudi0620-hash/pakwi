<?php

use App\Http\Controllers\Admin\AboutController;
use App\Http\Controllers\Admin\AiController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\JasaPortofolioController as AdminJasaPortofolioController;
use App\Http\Controllers\Admin\MessageController;
use App\Http\Controllers\Admin\PostController;
use App\Http\Controllers\Admin\ProjectController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\SharedFileController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\JasaPortofolioController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PublicController;
use Illuminate\Support\Facades\Route;

// ---- Situs publik ----
Route::get('/', [PublicController::class, 'home'])->name('home');
Route::get('/tentang', [PublicController::class, 'about'])->name('about');
Route::get('/portofolio', [PublicController::class, 'portfolio'])->name('portfolio');
Route::get('/portofolio/{slug}', [PublicController::class, 'portfolioShow'])->name('portfolio.show');
Route::get('/aplikasi', [PublicController::class, 'apps'])->name('apps');
Route::get('/berita', [PublicController::class, 'news'])->name('news');
Route::get('/berita/{slug}', [PublicController::class, 'newsShow'])->name('news.show');
Route::get('/berkas', [PublicController::class, 'files'])->name('files.index');
Route::get('/berkas/{sharedFile}/unduh', [PublicController::class, 'download'])->name('files.download');
Route::get('/portofolio-guru-dosen', [PublicController::class, 'layananPortofolio'])->name('layanan.portofolio');
Route::post('/portofolio-guru-dosen/pesan', [JasaPortofolioController::class, 'store'])
    ->middleware('throttle:5,10')->name('layanan.pesan');
Route::get('/kontak', [PublicController::class, 'contact'])->name('contact');
Route::post('/kontak', [PublicController::class, 'contactStore'])->name('contact.store');
Route::get('/sitemap.xml', [PublicController::class, 'sitemap'])->name('sitemap');
Route::get('/robots.txt', [PublicController::class, 'robots'])->name('robots');

// ---- Dashboard admin (login + admin) ----
Route::get('/dashboard', fn () => redirect()->route('admin.dashboard'))
    ->middleware(['auth', 'admin'])->name('dashboard');

Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::resource('projects', ProjectController::class)->except(['show']);
    Route::resource('files', SharedFileController::class)->except(['show']);
    Route::post('posts/upload-image', [PostController::class, 'uploadImage'])->name('posts.upload-image');
    Route::resource('posts', PostController::class)->except(['show']);
    Route::post('posts/{post}/publish', [PostController::class, 'publish'])->name('posts.publish');
    Route::post('posts/{post}/unpublish', [PostController::class, 'unpublish'])->name('posts.unpublish');
    Route::post('posts/{post}/share', [PostController::class, 'shareUpdate'])->name('posts.share');
    Route::get('berita-ai', [AiController::class, 'index'])->name('ai.index');
    Route::post('berita-ai/generate', [AiController::class, 'generate'])->name('ai.generate');
    Route::get('tentang', [AboutController::class, 'index'])->name('about.index');
    Route::post('tentang/info-ringkas', [AboutController::class, 'updateHeroInfo'])->name('about.hero-info');
    Route::post('tentang/bio', [AboutController::class, 'updateBio'])->name('about.bio');
    Route::post('tentang/timeline', [AboutController::class, 'storeTimeline'])->name('about.timeline.store');
    Route::put('tentang/timeline/{item}', [AboutController::class, 'updateTimeline'])->name('about.timeline.update');
    Route::post('tentang/foto', [AboutController::class, 'uploadPhoto'])->name('about.photo');
    Route::delete('tentang/timeline/{item}', [AboutController::class, 'destroyTimeline'])->name('about.timeline.destroy');
    Route::post('tentang/skill', [AboutController::class, 'storeSkill'])->name('about.skill.store');
    Route::put('tentang/skill/{skill}', [AboutController::class, 'updateSkill'])->name('about.skill.update');
    Route::delete('tentang/skill/{skill}', [AboutController::class, 'destroySkill'])->name('about.skill.destroy');
    Route::post('tentang/sertifikasi', [AboutController::class, 'storeCertification'])->name('about.certification.store');
    Route::put('tentang/sertifikasi/{certification}', [AboutController::class, 'updateCertification'])->name('about.certification.update');
    Route::delete('tentang/sertifikasi/{certification}', [AboutController::class, 'destroyCertification'])->name('about.certification.destroy');
    Route::get('pengaturan', [SettingController::class, 'index'])->name('settings.index');
    Route::post('pengaturan', [SettingController::class, 'update'])->name('settings.update');
    Route::post('pengaturan/gemini/test', [SettingController::class, 'testGemini'])->name('settings.gemini.test');
    Route::delete('pengaturan/gemini/key', [SettingController::class, 'deleteGeminiKey'])->name('settings.gemini.key.destroy');
    Route::post('pengaturan/password', [SettingController::class, 'updatePassword'])->name('settings.password');
    Route::get('pengguna', [UserController::class, 'index'])->name('users.index');
    Route::post('pengguna/{user}/toggle-admin', [UserController::class, 'toggleAdmin'])->name('users.toggle-admin');
    Route::delete('pengguna/{user}', [UserController::class, 'destroy'])->name('users.destroy');
    Route::get('jasa-portofolio', [AdminJasaPortofolioController::class, 'index'])->name('jasa.index');
    Route::post('jasa-portofolio/harga', [AdminJasaPortofolioController::class, 'updatePrices'])->name('jasa.prices');
    Route::patch('jasa-portofolio/{order}', [AdminJasaPortofolioController::class, 'update'])->name('jasa.update');
    Route::post('jasa-portofolio/{order}/arsip', [AdminJasaPortofolioController::class, 'archive'])->name('jasa.archive');
    Route::delete('jasa-portofolio/{order}', [AdminJasaPortofolioController::class, 'destroy'])->name('jasa.destroy');
    Route::get('pesan', [MessageController::class, 'index'])->name('messages.index');
    Route::get('pesan/{message}', [MessageController::class, 'show'])->name('messages.show');
    Route::delete('pesan/{message}', [MessageController::class, 'destroy'])->name('messages.destroy');
});

// Profil (Breeze) — hanya untuk akun admin yang login
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
