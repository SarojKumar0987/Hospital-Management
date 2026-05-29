<?php

namespace App\Livewire\Appointments;

use App\Models\{Patient, Doctor, Department, Appointment};
use Livewire\Component;

class Create extends Component
{
    public string $patient_id = '';
    public string $doctor_id = '';
    public string $department_id = '';
    public string $appointment_date = '';
    public string $appointment_time = '';
    public string $type = 'regular';
    public string $symptoms = '';
    public string $notes = '';
    public string $fee = '';

    protected $rules = [
        'patient_id' => 'required|exists:patients,id',
        'doctor_id' => 'required|exists:doctors,id',
        'department_id' => 'required|exists:departments,id',
        'appointment_date' => 'required|date|after_or_equal:today',
        'appointment_time' => 'required',
        'type' => 'required|in:regular,emergency,follow_up',
        'fee' => 'required|numeric|min:0',
    ];

    public function updatedDepartmentId(): void
    {
        $this->doctor_id = '';
    }

    public function updatedDoctorId(): void
    {
        if ($this->doctor_id) {
            $doctor = Doctor::find($this->doctor_id);
            $this->fee = $doctor?->consultation_fee ?? '';
        }
    }

    private function generateAppointmentNumber(): string
    {
        return 'APT-' . strtoupper(uniqid());
    }

    public function save(): void
    {
        $this->validate();

        Appointment::create([
            'appointment_number' => $this->generateAppointmentNumber(),
            'patient_id' => $this->patient_id,
            'doctor_id' => $this->doctor_id,
            'department_id' => $this->department_id,
            'appointment_date' => $this->appointment_date,
            'appointment_time' => $this->appointment_time,
            'type' => $this->type,
            'symptoms' => $this->symptoms,
            'notes' => $this->notes,
            'fee' => $this->fee,
            'status' => 'pending',
        ]);

        session()->flash('success', 'Appointment booked successfully.');
        $this->redirect(route('appointments.index'));
    }

    public function render()
    {
        $doctors = $this->department_id
            ? Doctor::with('user')->where('department_id', $this->department_id)->where('is_active', true)->get()
            : collect();

        return view('livewire.appointments.create', [
            'patients' => Patient::with('user')->get(),
            'departments' => Department::where('is_active', true)->get(),
            'doctors' => $doctors,
        ])->layout('layouts.app');
    }
}
