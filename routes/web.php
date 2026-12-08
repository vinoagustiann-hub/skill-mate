
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

// Student Controllers
use App\Http\Controllers\Student\ProfileController as StudentProfileController;
use App\Http\Controllers\Student\StudyPartnerController;
use App\Http\Controllers\Student\LearningHistoryController;
use App\Http\Controllers\Student\SessionReviewController as StudentSessionReviewController;
use App\Http\Controllers\Student\LearningRequestController as StudentLearningRequestController;
use App\Http\Controllers\Student\ExploreSkillController;
use App\Http\Controllers\Student\MySkillController;
use App\Http\Controllers\Student\MentoringSessionController as StudentMentoringSessionController;

// Admin Controllers
use App\Http\Controllers\Admin\SettingsController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\SessionReviewController;
use App\Http\Controllers\Admin\MentoringSessionController;
use App\Http\Controllers\Admin\LearningRequestController;
use App\Http\Controllers\Admin\SkillController;
use App\Http\Controllers\Admin\SkillCategoryController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\DashboardController;


// ==================================================
// HALAMAN UTAMA
// ==================================================

Route::get('/', function () {
    return redirect()->route('login');
});


// ==================================================
// AUTHENTICATION
// ==================================================

Route::get('/login', [AuthController::class, 'showLogin'])
    ->name('login');

Route::post('/login', [AuthController::class, 'login'])
    ->name('login.process');

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');


// ==================================================
// SELURUH ROUTE ADMIN
// ==================================================

Route::middleware(['auth', 'role:Admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        // Dashboard
        Route::get('/dashboard', [DashboardController::class, 'index'])
            ->name('dashboard');

        // ==========================================
        // MANAJEMEN PENGGUNA
        // ==========================================

        Route::get('/users', [UserController::class, 'index'])
            ->name('users.index');

        Route::get('/users/data', [UserController::class, 'data'])
            ->name('users.data');

        Route::get('/users/create', [UserController::class, 'create'])
            ->name('users.create');

        Route::post('/users', [UserController::class, 'store'])
            ->name('users.store');

        Route::get('/users/{id}/edit', [UserController::class, 'edit'])
            ->name('users.edit');

        Route::get('/users/{id}', [UserController::class, 'show'])
            ->name('users.show');

        Route::put('/users/{id}', [UserController::class, 'update'])
            ->name('users.update');

        Route::delete('/users/{id}', [UserController::class, 'destroy'])
            ->name('users.destroy');

        // ==========================================
        // ROLE & AKSES
        // ==========================================

        Route::get('/roles', function () {
            return view('admin.roles.index');
        })->name('roles.index');

        // ==========================================
        // KATEGORI SKILL
        // ==========================================

        Route::get('/categories', [SkillCategoryController::class, 'index'])
            ->name('categories.index');

        Route::get('/categories/data', [SkillCategoryController::class, 'data'])
            ->name('categories.data');

        Route::get('/categories/create', [SkillCategoryController::class, 'create'])
            ->name('categories.create');

        Route::post('/categories', [SkillCategoryController::class, 'store'])
            ->name('categories.store');

        Route::get('/categories/{id}/edit', [SkillCategoryController::class, 'edit'])
            ->name('categories.edit');

        Route::get('/categories/{id}', [SkillCategoryController::class, 'show'])
            ->name('categories.show');

        Route::put('/categories/{id}', [SkillCategoryController::class, 'update'])
            ->name('categories.update');

        Route::delete('/categories/{id}', [SkillCategoryController::class, 'destroy'])
            ->name('categories.destroy');

        // ==========================================
        // DATA SKILL
        // ==========================================

        Route::get('/skills', [SkillController::class, 'index'])
            ->name('skills.index');

        Route::get('/skills/data', [SkillController::class, 'data'])
            ->name('skills.data');

        Route::get('/skills/create', [SkillController::class, 'create'])
            ->name('skills.create');

        Route::post('/skills', [SkillController::class, 'store'])
            ->name('skills.store');

        Route::get('/skills/{id}/edit', [SkillController::class, 'edit'])
            ->name('skills.edit');

        Route::post('/skills', [SkillController::class, 'store'])
            ->name('skills.store');

        Route::get('/skills/{id}', [SkillController::class, 'show'])
            ->name('skills.show');

        Route::put('/skills/{id}', [SkillController::class, 'update'])
            ->name('skills.update');

        Route::delete('/skills/{id}', [SkillController::class, 'destroy'])
            ->name('skills.destroy');

        // ==========================================
        // PERMINTAAN BELAJAR
        // ==========================================

        Route::get('/learning-requests', [LearningRequestController::class, 'index'])
            ->name('learning-requests.index');

        Route::get('/learning-requests/data', [LearningRequestController::class, 'data'])
            ->name('learning-requests.data');

        Route::get('/learning-requests/{id}', [LearningRequestController::class, 'show'])
            ->name('learning-requests.show');

        // ==========================================
        // SESI MENTORING
        // ==========================================

        Route::get('/sessions', [MentoringSessionController::class, 'index'])
            ->name('sessions.index');

        Route::get('/sessions/data', [MentoringSessionController::class, 'data'])
            ->name('sessions.data');

        Route::get('/sessions/{id}', [MentoringSessionController::class, 'show'])
            ->name('sessions.show');

        // ==========================================
        // ULASAN
        // ==========================================

        Route::get('/reviews', [SessionReviewController::class, 'index'])
            ->name('reviews.index');

        Route::get('/reviews/data', [SessionReviewController::class, 'data'])
            ->name('reviews.data');

        Route::get('/reviews/{id}', [SessionReviewController::class, 'show'])
            ->name('reviews.show');

        // ==========================================
        // LAPORAN
        // ==========================================

        Route::get('/reports', [ReportController::class, 'index'])
            ->name('reports.index');

        Route::get('/reports/export', [ReportController::class, 'export'])
            ->name('reports.export');

        // ==========================================
        // PENGATURAN
        // ==========================================

        Route::get('/settings', [SettingsController::class, 'index'])
            ->name('settings.index');

        Route::put('/settings', [SettingsController::class, 'update'])
            ->name('settings.update');

    });

// ==================================================
// SELURUH ROUTE SISWA
// ==================================================

Route::middleware(['auth', 'role:Siswa'])->group(function () {

    // Dashboard Siswa
    Route::get('/student/dashboard', function () {
        return view('student.dashboard');
    })->name('student.dashboard');

    // ==============================================
    // SESI MENTORING
    // ==============================================

    Route::get('/student/sessions', [StudentMentoringSessionController::class, 'index'])
        ->name('student.sessions.index');

    Route::get('/student/sessions/create', [StudentMentoringSessionController::class, 'create'])
        ->name('student.sessions.create');

    Route::post('/student/sessions', [StudentMentoringSessionController::class, 'store'])
        ->name('student.sessions.store');

    Route::get('/student/sessions/{id}', [StudentMentoringSessionController::class, 'show'])
        ->name('student.sessions.show');

    Route::get('/student/sessions/{id}/edit', [StudentMentoringSessionController::class, 'edit'])
    ->name('student.sessions.edit');

    Route::put('/student/sessions/{id}', [StudentMentoringSessionController::class, 'update'])
        ->name('student.sessions.update');

    Route::patch('/student/sessions/{id}/cancel', [StudentMentoringSessionController::class, 'cancel'])
        ->name('student.sessions.cancel');

    // ==============================================
    // KEAHLIAN SAYA
    // ==============================================

    Route::get('/student/my-skills', [MySkillController::class, 'index'])
        ->name('student.my-skills.index');

    Route::get('/student/my-skills/create', [MySkillController::class, 'create'])
        ->name('student.my-skills.create');

    Route::post('/student/my-skills', [MySkillController::class, 'store'])
        ->name('student.my-skills.store');

    Route::patch('/student/my-skills/{id}/status', [MySkillController::class, 'toggleStatus'])
        ->name('student.my-skills.toggle-status');

    // ==============================================
    // JELAJAHI KEAHLIAN
    // ==============================================

    Route::get('/student/explore-skills', [ExploreSkillController::class, 'index'])
        ->name('student.explore-skills.index');

    Route::get('/student/explore-skills/{id}', [ExploreSkillController::class, 'show'])
        ->name('student.explore-skills.show');

    Route::get('/student/explore-skills/{userSkillId}/request', [StudentLearningRequestController::class, 'create'])
        ->name('student.learning-requests.create');

    Route::post('/student/explore-skills/{userSkillId}/request', [StudentLearningRequestController::class, 'store'])
        ->name('student.learning-requests.store');

    // ==============================================
    // PERMINTAAN BELAJAR
    // ==============================================

    Route::get('/student/incoming-requests', [StudentLearningRequestController::class, 'incoming'])
        ->name('student.learning-requests.incoming');

    Route::patch('/student/incoming-requests/{id}/status', [StudentLearningRequestController::class, 'updateStatus'])
        ->name('student.learning-requests.update-status');

    Route::get('/student/my-learning-requests', [StudentLearningRequestController::class, 'myRequests'])
        ->name('student.learning-requests.my-requests');

    Route::get('/my-learning-requests/{id}/meeting', [StudentLearningRequestController::class, 'openMeetingLink'])
        ->name('student.learning-requests.meeting');

    // ==============================================
    // CHECK-IN
    // ==============================================

    Route::get('/student/check-in/{token}', [StudentMentoringSessionController::class, 'showCheckIn'])
        ->name('student.check-in.show');

    Route::post('/student/check-in/{token}', [StudentMentoringSessionController::class, 'checkIn'])
        ->name('student.check-in.store');

    // ==============================================
    // ULASAN DAN RATING
    // ==============================================

    Route::get('/student/reviews', [StudentSessionReviewController::class, 'index'])
        ->name('student.reviews.index');

    Route::get('/student/sessions/{sessionId}/reviews/create', [StudentSessionReviewController::class, 'create'])
        ->name('student.reviews.create');

    Route::post('/student/sessions/{sessionId}/reviews', [StudentSessionReviewController::class, 'store'])
        ->name('student.reviews.store');

    // ==============================================
    // RIWAYAT BELAJAR
    // ==============================================

    Route::get('/student/learning-history', [LearningHistoryController::class, 'index'])
        ->name('student.learning-history.index');

    // ==============================================
    // TEMAN BELAJAR
    // ==============================================

    Route::get('/student/study-partners', [StudyPartnerController::class, 'index'])
        ->name('student.study-partners.index');

    // ==============================================
    // PROFIL SISWA
    // ==============================================

    Route::get('/student/profile', [StudentProfileController::class, 'index'])
        ->name('student.profile.index');

    Route::put('/student/profile', [StudentProfileController::class, 'update'])
        ->name('student.profile.update');

    Route::put('/student/profile/password', [StudentProfileController::class, 'updatePassword'])
        ->name('student.profile.password.update');

});
