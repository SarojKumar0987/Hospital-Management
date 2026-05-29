<?php

namespace App\Livewire\MedicalRecords;

use App\Models\{Appointment, MedicalRecord};
use Livewire\Component;

class Create extends Component
{
    public Appointment $appointment;
    public string $diagnosis = '';
    public string $prescription = '';
    public string $treatment = '';
    public string $lab_tests = '';
    public string $follow_up_date = '';
    public string $notes = '';

    protected $rules = [
        'diagnosis' => 'required|string',
        'prescription' => 'nullable|string',
        'treatment' => 'nullable|string',
        'lab_tests' => 'nullable|string',
        'follow_up_date' => 'nullable|date|after:today',
        'notes' => 'nullable|string',
    ];

    public function mount(Appointment $appointment): void
    {
        $this->appointment = $appointment->load(['patient.user', 'doctor.user']);
    }

    public function save(): void
    {
        $this->validate();

        MedicalRecord::create([
            'appointment_id' => $this->appointment->id,
            'patient_id' => $this->appointment->patient_id,
            'doctor_id' => $this->appointment->doctor_id,
            'diagnosis' => $this->diagnosis,
            'prescription' => $this->prescription,
            'treatment' => $this->treatment,
            'lab_tests' => $this->lab_tests,
            'follow_up_date' => $this->follow_up_date ?: null,
            'notes' => $this->notes,
        ]);

        $this->appointment->update(['status' => 'completed']);

        session()->flash('success', 'Medical record saved.');
        $this->redirect(route('appointments.index'));
    }

    public function render()
    {
        return view('livewire.medical-records.create')->layout('layouts.app');
    }
}
