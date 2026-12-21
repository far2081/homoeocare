<?php

use App\Http\Controllers\PaymentProofController;
use App\Http\Controllers\PrescriptionPrintController;
use App\Http\Controllers\ReceiptPrintController;
use App\Http\Controllers\VerificationDocumentController;
use App\Livewire\AboutPage;
use App\Livewire\AdminDashboard;
use App\Livewire\AdminLogin;
use App\Livewire\ClinicDirectory;
use App\Livewire\ContactPage;
use App\Livewire\DoctorDashboard;
use App\Livewire\DoctorDirectory;
use App\Livewire\DoctorLogin;
use App\Livewire\DoctorProfile;
use App\Livewire\DoctorRegistration;
use App\Livewire\HomePage;
use App\Livewire\HowItWorksPage;
use App\Livewire\PatientDashboard;
use App\Livewire\PatientForgotPassword;
use App\Livewire\PatientLogin;
use App\Livewire\PatientRegister;
use App\Livewire\PatientResetPassword;
use App\Livewire\StoreDirectory;
use Illuminate\Support\Facades\Route;

Route::get('/', HomePage::class)->name('home');
Route::get('/doctors', DoctorDirectory::class)->name('doctors.index');
Route::get('/doctors/{slug}', DoctorProfile::class)->name('doctors.show');
Route::get('/clinics', ClinicDirectory::class)->name('clinics.index');
Route::get('/stores', StoreDirectory::class)->name('stores.index');
Route::get('/register-doctor', DoctorRegistration::class)->name('doctors.register');
Route::get('/doctor/login', DoctorLogin::class)->name('doctor.login');
Route::get('/doctor/dashboard', DoctorDashboard::class)->middleware('doctor')->name('doctor.dashboard');
Route::get('/verification-documents/{document}', [VerificationDocumentController::class, 'download'])
    ->name('verification.documents.download');
Route::get('/payment-proofs/{payment}', [PaymentProofController::class, 'download'])
    ->name('payment.proofs.download');
Route::get('/prescriptions/{prescription}/print', [PrescriptionPrintController::class, 'show'])
    ->name('prescriptions.print');
Route::get('/clinic-receipts/{payment}/print', [ReceiptPrintController::class, 'show'])
    ->name('clinic.receipts.print');
Route::get('/patient/register', PatientRegister::class)->name('patient.register');
Route::get('/patient/login', PatientLogin::class)->name('patient.login');
Route::get('/patient/forgot-password', PatientForgotPassword::class)->name('patient.password.request');
Route::get('/patient/reset-password/{token}', PatientResetPassword::class)->name('password.reset');
Route::get('/patient/dashboard', PatientDashboard::class)->middleware('patient')->name('patient.dashboard');
Route::get('/about', AboutPage::class)->name('about');
Route::get('/how-it-works', HowItWorksPage::class)->name('how-it-works');
Route::get('/contact', ContactPage::class)->name('contact');
Route::view('/privacy-policy', 'legal.privacy-policy')->name('privacy-policy');
Route::view('/terms-and-conditions', 'legal.terms-and-conditions')->name('terms-and-conditions');
Route::view('/offline', 'offline')->name('offline');

Route::get('/admin/login', AdminLogin::class)->name('admin.login');
Route::get('/admin', AdminDashboard::class)->middleware('admin')->name('admin.dashboard');
