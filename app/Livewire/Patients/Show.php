<?php

namespace App\Livewire\Patients;

use App\Models\Patient;
use Livewire\Component;

class Show extends Component
{
    public Patient $patient;
    public string $activeTab = 'overview';

    public function mount(Patient $patient): void
    {
        $this->patient = $patient->load([
            'user',
            'appointments.doctor.user',
            'appointments.department',
            'medicalRecords.doctor.user',
            'invoices',
        ]);
    }

    public function setTab(string $tab): void
    {
        $this->activeTab = $tab;
    }

    public function render()
    {
        return view('livewire.patients.show')->layout('layouts.app');
    }
}
