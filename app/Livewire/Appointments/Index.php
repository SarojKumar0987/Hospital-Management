<?php

namespace App\Livewire\Appointments;

use App\Models\Appointment;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    public string $search = '';
    public string $filterStatus = '';
    public string $filterDate = '';

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function updateStatus(int $id, string $status): void
    {
        Appointment::findOrFail($id)->update(['status' => $status]);
        session()->flash('success', 'Appointment status updated.');
    }

    public function render()
    {
        $appointments = Appointment::with(['patient.user', 'doctor.user', 'department'])
            ->when(
                $this->search,
                fn($q) =>
                $q->where('appointment_number', 'like', '%' . $this->search . '%')
                    ->orWhereHas('patient.user', fn($u) => $u->where('name', 'like', '%' . $this->search . '%'))
            )
            ->when($this->filterStatus, fn($q) => $q->where('status', $this->filterStatus))
            ->when($this->filterDate, fn($q) => $q->whereDate('appointment_date', $this->filterDate))
            ->latest()->paginate(10);

        return view('livewire.appointments.index', compact('appointments'))->layout('layouts.app');
    }
}
