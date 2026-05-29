<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;

Route::get('/', fn() => redirect()->route('login'));

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Departments
    Route::get('/departments', \App\Livewire\Departments\Index::class)->name('departments.index');

    // Doctors
    Route::get('/doctors', \App\Livewire\Doctors\Index::class)->name('doctors.index');
    Route::get('/doctors/create', \App\Livewire\Doctors\Create::class)->name('doctors.create');
    Route::get('/doctors/{doctor}/edit', \App\Livewire\Doctors\Edit::class)->name('doctors.edit');

    // Patients
    Route::get('/patients', \App\Livewire\Patients\Index::class)->name('patients.index');
    Route::get('/patients/create', \App\Livewire\Patients\Create::class)->name('patients.create');
    Route::get('/patients/{patient}', \App\Livewire\Patients\Show::class)->name('patients.show');

    // Appointments
    Route::get('/appointments', \App\Livewire\Appointments\Index::class)->name('appointments.index');
    Route::get('/appointments/create', \App\Livewire\Appointments\Create::class)->name('appointments.create');
    Route::get('/appointments/{appointment}', \App\Livewire\Appointments\Show::class)->name('appointments.show');

    // Medical Records
    Route::get('/medical-records', \App\Livewire\MedicalRecords\Index::class)->name('medical-records.index');
    Route::get('/medical-records/create/{appointment}', \App\Livewire\MedicalRecords\Create::class)->name('medical-records.create');

    // Billing
    Route::get('/invoices', \App\Livewire\Billing\Index::class)->name('invoices.index');
    Route::get('/invoices/create/{appointment}', \App\Livewire\Billing\Create::class)->name('invoices.create');
    Route::get('/invoices/{invoice}', \App\Livewire\Billing\Show::class)->name('invoices.show');
});

require __DIR__ . '/auth.php';
