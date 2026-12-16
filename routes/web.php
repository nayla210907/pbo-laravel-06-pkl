<?php

use App\Http\Controllers\Admin\CompanyController as AdminCompanyController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\EvaluationController as AdminEvaluationController;
use App\Http\Controllers\Admin\LogbookController as AdminLogbookController;
use App\Http\Controllers\Admin\MentorController as AdminMentorController;
use App\Http\Controllers\Admin\MonitoringController as AdminMonitoringController;
use App\Http\Controllers\Admin\RegistrationController as AdminRegistrationController;
use App\Http\Controllers\Admin\StudentController as AdminStudentController;
use App\Http\Controllers\AttachmentController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\DashboardRedirectController;
use App\Http\Controllers\Mahasiswa\DashboardController as MahasiswaDashboardController;
use App\Http\Controllers\Mahasiswa\EvaluationController as MahasiswaEvaluationController;
use App\Http\Controllers\Mahasiswa\LogbookController as MahasiswaLogbookController;
use App\Http\Controllers\Mahasiswa\RegistrationController as MahasiswaRegistrationController;
use App\Http\Controllers\Pembimbing\DashboardController as PembimbingDashboardController;
use App\Http\Controllers\Pembimbing\EvaluationController as PembimbingEvaluationController;
use App\Http\Controllers\Pembimbing\LogbookController as PembimbingLogbookController;
use App\Http\Controllers\Pembimbing\MonitoringController as PembimbingMonitoringController;
use App\Http\Controllers\Pembimbing\StudentController as PembimbingStudentController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return Auth::check()
        ? redirect()->route('dashboard')
        : redirect()->route('login');
})->name('home');

Route::middleware('guest')->group(function (): void {
    Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/login', [AuthenticatedSessionController::class, 'store'])->name('login.store');
});

Route::middleware(['auth', 'active'])->group(function (): void {
    Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');
    Route::get('/dashboard', DashboardRedirectController::class)->name('dashboard');

    // Authorized file downloads (enforced via RegistrationPolicy & LogbookPolicy)
    Route::get('/registrations/{registration}/document', [AttachmentController::class, 'registrationDocument'])
        ->name('registrations.document');
    Route::get('/logbooks/{logbook}/evidence', [AttachmentController::class, 'logbookEvidence'])
        ->name('logbooks.evidence');

    Route::prefix('admin')
        ->name('admin.')
        ->middleware('role:admin')
        ->group(function (): void {
            Route::get('/dashboard', AdminDashboardController::class)->name('dashboard');
            Route::get('/monitoring', [AdminMonitoringController::class, 'index'])->name('monitoring.index');

            Route::resource('students', AdminStudentController::class);
            Route::resource('companies', AdminCompanyController::class);
            Route::resource('mentors', AdminMentorController::class);

            Route::get('/registrations', [AdminRegistrationController::class, 'index'])->name('registrations.index');
            Route::get('/registrations/{registration}', [AdminRegistrationController::class, 'show'])->name('registrations.show');
            Route::post('/registrations/{registration}/approve', [AdminRegistrationController::class, 'approve'])->name('registrations.approve');
            Route::post('/registrations/{registration}/reject', [AdminRegistrationController::class, 'reject'])->name('registrations.reject');
            Route::post('/registrations/{registration}/complete', [AdminRegistrationController::class, 'complete'])->name('registrations.complete');

            Route::get('/logbooks', [AdminLogbookController::class, 'index'])->name('logbooks.index');

            Route::get('/evaluations', [AdminEvaluationController::class, 'index'])->name('evaluations.index');
            Route::get('/evaluations/{registration}', [AdminEvaluationController::class, 'show'])->name('evaluations.show');
        });

    Route::prefix('mahasiswa')
        ->name('mahasiswa.')
        ->middleware('role:mahasiswa')
        ->group(function (): void {
            Route::get('/dashboard', MahasiswaDashboardController::class)->name('dashboard');

            Route::get('/registrations', [MahasiswaRegistrationController::class, 'index'])->name('registrations.index');
            Route::get('/registrations/create', [MahasiswaRegistrationController::class, 'create'])->name('registrations.create');
            Route::post('/registrations', [MahasiswaRegistrationController::class, 'store'])->name('registrations.store');
            Route::get('/registrations/{registration}', [MahasiswaRegistrationController::class, 'show'])->name('registrations.show');

            Route::resource('logbooks', MahasiswaLogbookController::class)->except(['show']);
            Route::get('/evaluations', [MahasiswaEvaluationController::class, 'index'])->name('evaluations.index');
        });

    Route::prefix('pembimbing')
        ->name('pembimbing.')
        ->middleware('role:pembimbing')
        ->group(function (): void {
            Route::get('/dashboard', PembimbingDashboardController::class)->name('dashboard');
            Route::get('/monitoring', [PembimbingMonitoringController::class, 'index'])->name('monitoring.index');

            Route::get('/students', [PembimbingStudentController::class, 'index'])->name('students.index');
            Route::get('/students/{registration}', [PembimbingStudentController::class, 'show'])->name('students.show');

            Route::get('/logbooks', [PembimbingLogbookController::class, 'index'])->name('logbooks.index');
            Route::patch('/logbooks/{logbook}/review', [PembimbingLogbookController::class, 'review'])->name('logbooks.review');

            Route::get('/evaluations', [PembimbingEvaluationController::class, 'index'])->name('evaluations.index');
            Route::get('/evaluations/{registration}/edit', [PembimbingEvaluationController::class, 'edit'])->name('evaluations.edit');
            Route::put('/evaluations/{registration}', [PembimbingEvaluationController::class, 'upsert'])->name('evaluations.upsert');
        });
});
