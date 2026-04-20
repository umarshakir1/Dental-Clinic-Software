<?php

use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DiseaseController;
use App\Http\Controllers\DoctorController;
use App\Http\Controllers\DoctorScheduleController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\PatientController;
use App\Http\Controllers\PatientFileController;
use App\Http\Controllers\PrescriptionController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\ConsentFormController;
use App\Http\Controllers\TreatmentController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn() => redirect()->route('login'));
Route::get('/logout', fn() => redirect()->route('login'));

Route::middleware(['auth', 'verified'])->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Doctors
    Route::resource('doctors', DoctorController::class);
    Route::get('doctors/{doctor}/schedules', [DoctorScheduleController::class, 'index'])->name('doctors.schedules');
    Route::post('doctors/{doctor}/schedules', [DoctorScheduleController::class, 'store'])->name('doctors.schedules.store');
    Route::delete('doctors/{doctor}/schedules/{schedule}', [DoctorScheduleController::class, 'destroy'])->name('doctors.schedules.destroy');

    // Patients
    Route::resource('patients', PatientController::class);
    Route::get('patients/{patient}/files', [PatientFileController::class, 'index'])->name('patients.files');
    Route::post('patients/{patient}/assign-doctor', [PatientController::class, 'assignDoctor'])->name('patients.assign-doctor');
    Route::delete('patients/{patient}/remove-doctor/{doctor}', [PatientController::class, 'removeDoctor'])->name('patients.remove-doctor');
    Route::post('patient-files', [PatientFileController::class, 'store'])->name('patient-files.store');
    Route::get('patient-files/{file}/download', [PatientFileController::class, 'download'])->name('patient-files.download');
    Route::delete('patient-files/{file}', [PatientFileController::class, 'destroy'])->name('patient-files.destroy');

    // Appointments
    Route::resource('appointments', AppointmentController::class);
    Route::get('/calendar', [AppointmentController::class, 'calendar'])->name('appointments.calendar');
    Route::post('appointments/{appointment}/cancel', [AppointmentController::class, 'cancel'])->name('appointments.cancel');
    Route::post('appointments/walk-in', [AppointmentController::class, 'walkIn'])->name('appointments.walk-in');
    Route::get('api/slots', [AppointmentController::class, 'getSlots'])->name('appointments.slots');

    // Diseases & Treatments
    Route::resource('diseases', DiseaseController::class);
    Route::resource('treatments', TreatmentController::class);

    // Prescriptions
    Route::resource('prescriptions', PrescriptionController::class)->except(['edit', 'update']);
    Route::get('prescriptions/{prescription}/download', [PrescriptionController::class, 'download'])->name('prescriptions.download');

    // Invoices
    Route::resource('invoices', InvoiceController::class)->except(['edit', 'update']);
    Route::post('invoices/{invoice}/pay', [InvoiceController::class, 'markPaid'])->name('invoices.pay');
    Route::get('invoices/{invoice}/download', [InvoiceController::class, 'download'])->name('invoices.download');

    // Reports
    Route::prefix('reports')->name('reports.')->group(function () {
        Route::get('/', [ReportController::class, 'index'])->name('index');
        Route::get('/revenue', [ReportController::class, 'revenue'])->name('revenue');
        Route::get('/doctor-performance', [ReportController::class, 'doctorPerformance'])->name('doctor-performance');
        Route::get('/top-diseases', [ReportController::class, 'topDiseases'])->name('top-diseases');
        Route::get('/patient-visits', [ReportController::class, 'patientVisits'])->name('patient-visits');
        Route::get('/treatment', [ReportController::class, 'treatmentReport'])->name('treatment');
        Route::get('/export/revenue', [ReportController::class, 'exportRevenue'])->name('export.revenue');
        Route::get('/export/doctor-performance', [ReportController::class, 'exportDoctorPerformance'])->name('export.doctor-performance');
        Route::get('/export/top-diseases', [ReportController::class, 'exportTopDiseases'])->name('export.top-diseases');
        Route::get('/export/patient-visits', [ReportController::class, 'exportPatientVisits'])->name('export.patient-visits');
        Route::get('/export/treatment', [ReportController::class, 'exportTreatmentReport'])->name('export.treatment');
    });

    // Consent Forms
    Route::resource('consent-forms', ConsentFormController::class);
    Route::post('consent-forms/{consentForm}/assign', [ConsentFormController::class, 'assign'])->name('consent-forms.assign');
    Route::get('patient-consent/{patientConsentForm}/sign', [ConsentFormController::class, 'signPage'])->name('patient-consent.sign');
    Route::post('patient-consent/{patientConsentForm}/sign', [ConsentFormController::class, 'sign'])->name('patient-consent.sign.submit');
    Route::post('patient-consent/{patientConsentForm}/decline', [ConsentFormController::class, 'decline'])->name('patient-consent.decline');

    // User Management (admin only)
    Route::middleware('role:admin')->group(function () {
        Route::resource('users', UserController::class)->except(['show']);
    });

    // Settings
    Route::get('/settings', [SettingController::class, 'index'])->name('settings.index');
    Route::post('/settings', [SettingController::class, 'update'])->name('settings.update');

    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
