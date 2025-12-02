<?php

use Illuminate\Support\Facades\Route;

// Controllers
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\CourseController;
use App\Http\Controllers\Admin\ClassController;
use App\Http\Controllers\Admin\PaymentController;
use App\Http\Controllers\Admin\SettingsController;
use App\Http\Controllers\Instructor\DashboardController as InstructorDashboard;
use App\Http\Controllers\Instructor\StudentController;
use App\Http\Controllers\Instructor\AttendanceController;
use App\Http\Controllers\Instructor\GradeController;
use App\Http\Controllers\Instructor\ScheduleController;
use App\Http\Controllers\Instructor\ProfileController;
use App\Http\Controllers\Instructor\TeachingHistoryController; // ← tambahkan ini
use App\Http\Controllers\Manager\DashboardController as ManagerDashboard;
use App\Http\Controllers\Manager\FinanceController as ManagerFinance;
use App\Http\Controllers\Manager\PerformanceController as ManagerPerformance;
use App\Http\Controllers\Manager\StatisticsController as ManagerStatistics;
use App\Http\Controllers\Manager\AttendanceController as ManagerAttendance;
use App\Http\Controllers\Manager\SettingsController as ManagerSettings;
use App\Http\Controllers\Manager\FinanceExportController;
use App\Http\Controllers\Manager\PerformanceExportController;
use App\Http\Controllers\Manager\StatisticsExportController;
use App\Http\Controllers\Manager\AttendanceExportController;




// Middleware
use App\Http\Middleware\IsAdmin;


// ============================
// AUTH
// ============================

Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login'])->name('login.process');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');


// ============================
// ADMIN PROTECTED ROUTES
// ============================

Route::middleware(['auth', IsAdmin::class])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        // Dashboard
        Route::get('/dashboard', [DashboardController::class, 'index'])
            ->name('dashboard');


        // USERS
        Route::get('/users', [UserController::class, 'index'])->name('users.index');
        Route::get('/users/create', [UserController::class, 'create'])->name('users.create');
        Route::post('/users', [UserController::class, 'store'])->name('users.store');
        Route::get('/users/{id}/edit', [UserController::class, 'edit'])->name('users.edit');
        Route::put('/users/{id}', [UserController::class, 'update'])->name('users.update');
        Route::delete('/users/{id}', [UserController::class, 'destroy'])->name('users.destroy');


        // COURSES
        Route::get('/courses', [CourseController::class, 'index'])->name('courses.index');
        Route::get('/courses/create', [CourseController::class, 'create'])->name('courses.create');
        Route::post('/courses', [CourseController::class, 'store'])->name('courses.store');
        Route::get('/courses/{id}/edit', [CourseController::class, 'edit'])->name('courses.edit');
        Route::put('/courses/{id}', [CourseController::class, 'update'])->name('courses.update');
        Route::delete('/courses/{id}', [CourseController::class, 'destroy'])->name('courses.destroy');


        // CLASS SCHEDULES
        Route::get('/classes', [ClassController::class, 'index'])->name('classes.index');
        Route::get('/classes/create', [ClassController::class, 'create'])->name('classes.create');
        Route::post('/classes', [ClassController::class, 'store'])->name('classes.store');
        Route::get('/classes/{id}/edit', [ClassController::class, 'edit'])->name('classes.edit');
        Route::put('/classes/{id}', [ClassController::class, 'update'])->name('classes.update');
        Route::delete('/classes/{id}', [ClassController::class, 'destroy'])->name('classes.destroy');


        // PAYMENTS
        Route::get('/payments', [PaymentController::class, 'index'])->name('payments.index');
        Route::get('/payments/create', [PaymentController::class, 'create'])->name('payments.create');
        Route::post('/payments', [PaymentController::class, 'store'])->name('payments.store');
        Route::get('/payments/{id}/edit', [PaymentController::class, 'edit'])->name('payments.edit');
        Route::put('/payments/{id}', [PaymentController::class, 'update'])->name('payments.update');
        Route::delete('/payments/{id}', [PaymentController::class, 'destroy'])->name('payments.destroy');


       // REPORTS
Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');

Route::get('/reports/export/pdf', [ReportController::class, 'exportPdf'])
    ->name('reports.export.pdf');

Route::get('/reports/export/csv', [ReportController::class, 'csv'])
    ->name('reports.export.csv');


        // SETTINGS
        Route::get('/settings', [SettingsController::class, 'index'])
            ->name('settings.index');
        Route::post('/settings', [SettingsController::class, 'update'])
            ->name('settings.update');

    });

Route::middleware(['auth', 'is_instructor'])
    ->prefix('instructor')
    ->name('instructor.')
    ->group(function () {

        // Dashboard (WAJIB ADA)
        Route::get('/dashboard', [InstructorDashboard::class, 'index'])
            ->name('dashboard');

        // Jadwal Mengajar (FIXED)
        Route::get('/schedule', [ScheduleController::class, 'index'])
            ->name('schedule');

         // Daftar siswa (instruktur)
// Daftar siswa
Route::get('/students', [StudentController::class, 'index'])
    ->name('students.index');

Route::post('/students/store', [StudentController::class, 'store'])
    ->name('students.store');

Route::put('/students/{id}', [StudentController::class, 'update'])
    ->name('students.update');

Route::delete('/students/{id}', [StudentController::class, 'destroy'])
    ->name('students.destroy');

    Route::get('/attendance', [AttendanceController::class, 'index'])
    ->name('attendance');

Route::post('/attendance/store', [AttendanceController::class, 'store'])
    ->name('attendance.store');


        // Penilaian
        Route::get('/grades', [GradeController::class, 'index'])->name('grades');
        Route::get('/grades/create', [GradeController::class, 'create'])->name('grades.create');
        Route::post('/grades/store', [GradeController::class, 'store'])->name('grades.store');
        Route::get('/grades/{id}/edit', [GradeController::class, 'edit'])->name('grades.edit');
        Route::put('/grades/{id}', [GradeController::class, 'update'])->name('grades.update');
        Route::delete('/grades/{id}', [GradeController::class, 'destroy'])->name('grades.destroy');

        // Riwayat Mengajar
        Route::get('/history', [TeachingHistoryController::class, 'index'])
            ->name('history');

        Route::get('/instructor/teaching-history', 
    [\App\Http\Controllers\Instructor\TeachingHistoryController::class, 'index']
)->name('instructor.teaching.history');

        // Profil
        Route::get('/profile', [ProfileController::class, 'index'])
            ->name('profile');

    });

// ===============================================
// STUDENT PROTECTED ROUTES
// ===============================================
Route::middleware(['auth', 'is_student'])
    ->prefix('student')
    ->name('student.')
    ->group(function () {

        Route::get('/dashboard', [\App\Http\Controllers\Student\DashboardController::class, 'index'])
            ->name('dashboard');

        // Jadwal Kelas
        Route::get('/schedule', [\App\Http\Controllers\Student\ScheduleController::class, 'index'])
            ->name('schedule');

        // Nilai & Catatan
        Route::get('/grades', [\App\Http\Controllers\Student\GradeController::class, 'index'])
            ->name('grades');

        // Pembayaran
        Route::get('/payments', [\App\Http\Controllers\Student\PaymentController::class, 'index'])
            ->name('payments');

        // Form Bayar Kursus
        Route::get('/payments/pay', [\App\Http\Controllers\Student\PaymentController::class, 'create'])
            ->name('payments.create');

        Route::post('/payments/store', [\App\Http\Controllers\Student\PaymentController::class, 'store'])
            ->name('payments.store');

        // Riwayat Kursus
        Route::get('/history', [\App\Http\Controllers\Student\HistoryController::class, 'index'])
            ->name('history');

        // Profil
        Route::get('/profile', [\App\Http\Controllers\Student\ProfileController::class, 'index'])
            ->name('profile');

        // Edit Profil
        Route::get('/profile/edit', [\App\Http\Controllers\Student\ProfileController::class, 'edit'])
            ->name('profile.edit');

        Route::post('/profile/update', [\App\Http\Controllers\Student\ProfileController::class, 'update'])
            ->name('profile.update');

            // Halaman form bayar kursus

    });



Route::middleware(['auth', 'is_manager'])
    ->prefix('manager')
    ->name('manager.')
    ->group(function () {

        Route::get('/dashboard', [ManagerDashboard::class, 'index'])
            ->name('dashboard');

        Route::get('/finance', [ManagerFinance::class, 'index'])
            ->name('finance');

        Route::get('/performance', [ManagerPerformance::class, 'index'])
            ->name('performance');

        Route::get('/statistics', [ManagerStatistics::class, 'index'])
            ->name('statistics');

        Route::get('/attendance', [ManagerAttendance::class, 'index'])
            ->name('attendance');

       // halaman pengaturan
Route::get('/settings', [ManagerSettings::class, 'index'])
    ->name('settings');

// update pengaturan
Route::post('/settings/update', [ManagerSettings::class, 'update'])
    ->name('settings.update');


        Route::get('/finance/export/pdf', [FinanceExportController::class, 'exportPDF'])
    ->name('finance.export.pdf');

Route::get('/finance/export/excel', [FinanceExportController::class, 'exportExcel'])
    ->name('finance.export.excel');

        Route::get('/performance/export/pdf', [PerformanceExportController::class, 'exportPDF'])
    ->name('performance.export.pdf');

Route::get('/performance/export/excel', [PerformanceExportController::class, 'exportExcel'])
    ->name('performance.export.excel');

       Route::get('/statistics/export/pdf', [StatisticsExportController::class, 'exportPDF'])
    ->name('statistics.export.pdf');

Route::get('/statistics/export/excel', [StatisticsExportController::class, 'exportExcel'])
    ->name('statistics.export.excel');

        Route::get('/attendance/export/pdf', [AttendanceExportController::class, 'exportPDF'])
    ->name('attendance.export.pdf');

Route::get('/attendance/export/excel', [AttendanceExportController::class, 'exportExcel'])
    ->name('attendance.export.excel');
    });




