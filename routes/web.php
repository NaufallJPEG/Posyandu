<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PatientController;
use App\Http\Controllers\ChildExaminationController;
use App\Http\Controllers\PregnancyExaminationController;
use App\Http\Controllers\ElderlyExaminationController;
use App\Http\Controllers\ImmunizationController;
use App\Http\Controllers\MedicalHistoryController;
use App\Http\Controllers\ScheduleController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\WebsiteSettingController;
use App\Http\Controllers\UserController;

Route::get('/', function () {
    return auth()->check() ? redirect()->route('dashboard') : redirect()->route('login');
})->name('home');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Pasien
    Route::resource('patients', PatientController::class);
    Route::get('/pasien/anak', [PatientController::class, 'index'])->name('patients.anak')->defaults('category', 'anak');
    Route::get('/pasien/ibu-hamil', [PatientController::class, 'index'])->name('patients.ibu_hamil')->defaults('category', 'ibu_hamil');
    Route::get('/pasien/lansia', [PatientController::class, 'index'])->name('patients.lansia')->defaults('category', 'lansia');

    // Pemeriksaan (nested)
    Route::post('/patients/{patient}/child-examinations', [ChildExaminationController::class, 'store'])->name('child-examinations.store');
    Route::delete('/patients/{patient}/child-examinations/{childExamination}', [ChildExaminationController::class, 'destroy'])->name('child-examinations.destroy');

    Route::post('/patients/{patient}/pregnancy-examinations', [PregnancyExaminationController::class, 'store'])->name('pregnancy-examinations.store');
    Route::delete('/patients/{patient}/pregnancy-examinations/{pregnancyExamination}', [PregnancyExaminationController::class, 'destroy'])->name('pregnancy-examinations.destroy');

    Route::post('/patients/{patient}/elderly-examinations', [ElderlyExaminationController::class, 'store'])->name('elderly-examinations.store');
    Route::delete('/patients/{patient}/elderly-examinations/{elderlyExamination}', [ElderlyExaminationController::class, 'destroy'])->name('elderly-examinations.destroy');

    // Imunisasi
    Route::get('/imunisasi', [ImmunizationController::class, 'index'])->name('immunizations.index');
    Route::post('/patients/{patient}/immunizations', [ImmunizationController::class, 'store'])->name('immunizations.store');
    Route::delete('/patients/{patient}/immunizations/{immunization}', [ImmunizationController::class, 'destroy'])->name('immunizations.destroy');

    // Riwayat penyakit
    Route::get('/riwayat-penyakit', [MedicalHistoryController::class, 'index'])->name('medical-histories.index');
    Route::post('/patients/{patient}/medical-histories', [MedicalHistoryController::class, 'store'])->name('medical-histories.store');
    Route::delete('/patients/{patient}/medical-histories/{medicalHistory}', [MedicalHistoryController::class, 'destroy'])->name('medical-histories.destroy');

    // Riwayat pemeriksaan (alias view via reports-like page / we use patient detail; also provide a combined page)
    Route::get('/riwayat-pemeriksaan', function () {
        $child = \App\Models\ChildExamination::with('patient')->latest('examination_date')->take(20)->get();
        $pregnancy = \App\Models\PregnancyExamination::with('patient')->latest('examination_date')->take(20)->get();
        $elderly = \App\Models\ElderlyExamination::with('patient')->latest('examination_date')->take(20)->get();
        return view('examinations.index', compact('child', 'pregnancy', 'elderly'));
    })->name('examinations.index');

    // Jadwal
    Route::get('/jadwal', [ScheduleController::class, 'index'])->name('schedules.index');
    Route::post('/jadwal', [ScheduleController::class, 'store'])->name('schedules.store');
    Route::put('/jadwal/{schedule}', [ScheduleController::class, 'update'])->name('schedules.update');
    Route::delete('/jadwal/{schedule}', [ScheduleController::class, 'destroy'])->name('schedules.destroy');

    // Laporan
    Route::get('/laporan', [ReportController::class, 'index'])->name('reports.index');
    Route::get('/laporan/export', [ReportController::class, 'export'])->name('reports.export');
    Route::get('/laporan/cetak', [ReportController::class, 'print'])->name('reports.print');

    // Pengaturan background (admin only)
    Route::middleware('role:admin')->group(function () {
        Route::get('/pengaturan/background', [WebsiteSettingController::class, 'edit'])->name('settings.background');
        Route::post('/pengaturan/background', [WebsiteSettingController::class, 'update'])->name('settings.background.update');
        Route::post('/pengaturan/background/reset', [WebsiteSettingController::class, 'reset'])->name('settings.background.reset');

        // Manajemen pengguna
        Route::get('/pengguna', [UserController::class, 'index'])->name('users.index');
        Route::post('/pengguna', [UserController::class, 'store'])->name('users.store');
        Route::put('/pengguna/{user}', [UserController::class, 'update'])->name('users.update');
        Route::delete('/pengguna/{user}', [UserController::class, 'destroy'])->name('users.destroy');
    });
});
