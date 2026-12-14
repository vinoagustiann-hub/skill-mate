<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\MonitoringController;
use App\Http\Controllers\Admin\SkillCatalogController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Student\LearningActivityController;
use App\Http\Controllers\Student\LearningRequestController;
use App\Http\Controllers\Student\MentoringSessionController;
use App\Http\Controllers\Student\ProfileController;
use App\Http\Controllers\Student\SkillController;
use Illuminate\Support\Facades\Route;

// Halaman Utama
Route::get('/', function () {
    return redirect()->route('login');
});

// Authentication
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.process');
Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// Seluruh Route Admin
Route::middleware(['auth', 'role:Admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function (): void {
        // Dashboard, Laporan & Pengaturan
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
        Route::get('/reports', [DashboardController::class, 'reports'])->name('reports.index');
        Route::get('/reports/export', [DashboardController::class, 'exportReport'])->name('reports.export');
        Route::get('/settings', [DashboardController::class, 'settings'])->name('settings.index');
        Route::put('/settings', [DashboardController::class, 'updateSettings'])->name('settings.update');

        // Role & Akses
        Route::get('/roles', function () {
            return view('admin.roles.index');
        })->name('roles.index');

        // Manajemen Pengguna
        Route::get('/users', [UserController::class, 'index'])->name('users.index');
        Route::get('/users/data', [UserController::class, 'data'])->name('users.data');
        Route::get('/users/create', [UserController::class, 'create'])->name('users.create');
        Route::post('/users', [UserController::class, 'store'])->name('users.store');
        Route::get('/users/{id}/edit', [UserController::class, 'edit'])->name('users.edit');
        Route::get('/users/{id}', [UserController::class, 'show'])->name('users.show');
        Route::put('/users/{id}', [UserController::class, 'update'])->name('users.update');
        Route::delete('/users/{id}', [UserController::class, 'destroy'])->name('users.destroy');

        // Kategori Skill
        Route::get('/categories', [SkillCatalogController::class, 'categoriesIndex'])->name('categories.index');
        Route::get('/categories/data', [SkillCatalogController::class, 'categoriesData'])->name('categories.data');
        Route::get('/categories/create', [SkillCatalogController::class, 'createCategory'])->name('categories.create');
        Route::post('/categories', [SkillCatalogController::class, 'storeCategory'])->name('categories.store');
        Route::get('/categories/{id}/edit', [SkillCatalogController::class, 'editCategory'])->name('categories.edit');
        Route::get('/categories/{id}', [SkillCatalogController::class, 'showCategory'])->name('categories.show');
        Route::put('/categories/{id}', [SkillCatalogController::class, 'updateCategory'])->name('categories.update');
        Route::delete('/categories/{id}', [SkillCatalogController::class, 'destroyCategory'])->name('categories.destroy');

        // Data Skill
        Route::get('/skills', [SkillCatalogController::class, 'skillsIndex'])->name('skills.index');
        Route::get('/skills/data', [SkillCatalogController::class, 'skillsData'])->name('skills.data');
        Route::get('/skills/create', [SkillCatalogController::class, 'createSkill'])->name('skills.create');
        Route::post('/skills', [SkillCatalogController::class, 'storeSkill'])->name('skills.store');
        Route::get('/skills/{id}/edit', [SkillCatalogController::class, 'editSkill'])->name('skills.edit');
        // Export Excel
        Route::get('/skills/export', [SkillCatalogController::class, 'exportSkills'])->name('skills.export');
        
        Route::get('/skills/{id}', [SkillCatalogController::class, 'showSkill'])->name('skills.show');
        Route::put('/skills/{id}', [SkillCatalogController::class, 'updateSkill'])->name('skills.update');
        Route::delete('/skills/{id}', [SkillCatalogController::class, 'destroySkill'])->name('skills.destroy');

        // Permintaan Belajar
        Route::get('/learning-requests', [MonitoringController::class, 'learningRequests'])->name('learning-requests.index');
        Route::get('/learning-requests/data', [MonitoringController::class, 'learningRequestsData'])->name('learning-requests.data');
        Route::get('/learning-requests/{id}', [MonitoringController::class, 'showLearningRequest'])->name('learning-requests.show');

        // Sesi Mentoring
        Route::get('/sessions', [MonitoringController::class, 'sessions'])->name('sessions.index');
        Route::get('/sessions/data', [MonitoringController::class, 'sessionsData'])->name('sessions.data');
        Route::get('/sessions/{id}', [MonitoringController::class, 'showSession'])->name('sessions.show');

        // Ulasan
        Route::get('/reviews', [MonitoringController::class, 'reviews'])->name('reviews.index');
        Route::get('/reviews/data', [MonitoringController::class, 'reviewsData'])->name('reviews.data');
        Route::get('/reviews/{id}', [MonitoringController::class, 'showReview'])->name('reviews.show');
    });

// Seluruh Route Siswa
Route::middleware(['auth', 'role:Siswa'])->group(function (): void {
    Route::get('/student/dashboard', function () {
        return view('student.dashboard');
    })->name('student.dashboard');

    // Sesi Mentoring & Check-In
    Route::get('/student/sessions', [MentoringSessionController::class, 'index'])->name('student.sessions.index');
    Route::get('/student/sessions/create', [MentoringSessionController::class, 'create'])->name('student.sessions.create');
    Route::post('/student/sessions', [MentoringSessionController::class, 'store'])->name('student.sessions.store');
    Route::get('/student/sessions/{id}', [MentoringSessionController::class, 'show'])->name('student.sessions.show');
    Route::get('/student/sessions/{id}/edit', [MentoringSessionController::class, 'edit'])->name('student.sessions.edit');
    Route::put('/student/sessions/{id}', [MentoringSessionController::class, 'update'])->name('student.sessions.update');
    Route::patch('/student/sessions/{id}/cancel', [MentoringSessionController::class, 'cancel'])->name('student.sessions.cancel');
    Route::get('/student/check-in/{token}', [MentoringSessionController::class, 'showCheckIn'])->name('student.check-in.show');
    Route::post('/student/check-in/{token}', [MentoringSessionController::class, 'checkIn'])->name('student.check-in.store');

    // Keahlian Saya & Jelajahi Keahlian
    Route::get('/student/my-skills', [SkillController::class, 'mySkills'])->name('student.my-skills.index');
    Route::get('/student/my-skills/create', [SkillController::class, 'createMySkill'])->name('student.my-skills.create');
    Route::post('/student/my-skills', [SkillController::class, 'storeMySkill'])->name('student.my-skills.store');
    Route::patch('/student/my-skills/{id}/status', [SkillController::class, 'toggleMySkillStatus'])->name('student.my-skills.toggle-status');
    Route::get('/student/explore-skills', [SkillController::class, 'explore'])->name('student.explore-skills.index');
    Route::get('/student/explore-skills/{id}', [SkillController::class, 'showExplore'])->name('student.explore-skills.show');

    // Permintaan Belajar
    Route::get('/student/explore-skills/{userSkillId}/request', [LearningRequestController::class, 'create'])->name('student.learning-requests.create');
    Route::post('/student/explore-skills/{userSkillId}/request', [LearningRequestController::class, 'store'])->name('student.learning-requests.store');
    Route::get('/student/incoming-requests', [LearningRequestController::class, 'incoming'])->name('student.learning-requests.incoming');
    Route::patch('/student/incoming-requests/{id}/status', [LearningRequestController::class, 'updateStatus'])->name('student.learning-requests.update-status');
    Route::get('/student/my-learning-requests', [LearningRequestController::class, 'myRequests'])->name('student.learning-requests.my-requests');
    Route::get('/my-learning-requests/{id}/meeting', [LearningRequestController::class, 'openMeetingLink'])->name('student.learning-requests.meeting');

    // Ulasan, Riwayat Belajar & Teman Belajar
    Route::get('/student/reviews', [LearningActivityController::class, 'reviews'])->name('student.reviews.index');
    Route::get('/student/sessions/{sessionId}/reviews/create', [LearningActivityController::class, 'createReview'])->name('student.reviews.create');
    Route::post('/student/sessions/{sessionId}/reviews', [LearningActivityController::class, 'storeReview'])->name('student.reviews.store');
    Route::get('/student/learning-history', [LearningActivityController::class, 'history'])->name('student.learning-history.index');
    Route::get('/student/study-partners', [LearningActivityController::class, 'studyPartners'])->name('student.study-partners.index');

    // Profil Siswa
    Route::get('/student/profile', [ProfileController::class, 'index'])->name('student.profile.index');
    Route::put('/student/profile', [ProfileController::class, 'update'])->name('student.profile.update');
    Route::put('/student/profile/password', [ProfileController::class, 'updatePassword'])->name('student.profile.password.update');
});
