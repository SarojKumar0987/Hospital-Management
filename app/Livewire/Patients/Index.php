<?php

namespace App\Livewire\Patients;

use App\Models\Patient;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    public string $search = '';
    public string $filterBloodGroup = '';

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function render()
    {
        $patients = Patient::with('user')
            ->when(
                $this->search,
                fn($q) =>
                $q->whereHas('user', fn($u) => $u->where('name', 'like', '%' . $this->search . '%'))
                    ->orWhere('patient_id', 'like', '%' . $this->search . '%')
            )
            ->when($this->filterBloodGroup, fn($q) => $q->where('blood_group', $this->filterBloodGroup))
            ->latest()->paginate(10);

        return view('livewire.patients.index', compact('patients'))->layout('layouts.app');
    }
}
