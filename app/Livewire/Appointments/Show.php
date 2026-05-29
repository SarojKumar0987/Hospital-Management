<?php

namespace App\Livewire\Appointments;

use App\Models\Appointment;
use Livewire\Component;

class Show extends Component
{
    public Appointment $appointment;

    public function mount(Appointment $appointment): void
    {
        $this->appointment = $appointment->load([
            'patient.user',
            'doctor.user',
            'doctor.department',
            'department',
            'medicalRecord',
            'invoice',
        ]);
    }

    public function updateStatus(string $status): void
    {
        $this->appointment->update(['status' => $status]);
        $this->appointment->refresh();
        session()->flash('success', 'Appointment status updated.');
    }

    public function render()
    {
        return view('livewire.appointments.show')->layout('layouts.app');
    }
}
