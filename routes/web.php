<?php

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
Route::get('/about', AboutPage::class)->name('about');
Route::get('/contact', ContactPage::class)->name('contact');

Route::get('/admin/login', AdminLogin::class)->name('admin.login');
Route::get('/admin', AdminDashboard::class)->middleware('admin')->name('admin.dashboard');
