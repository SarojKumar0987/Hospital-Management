<?php

namespace App\Livewire\Doctors;

use App\Models\{Doctor, Department};
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    public string $search = '';
    public string $filterDepartment = '';
    public string $filterStatus = '';

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function toggleStatus(int $id): void
    {
        $doctor = Doctor::findOrFail($id);
        $doctor->update(['is_active' => !$doctor->is_active]);
        session()->flash('success', 'Doctor status updated.');
    }

    public function delete(int $id): void
    {
        $doctor = Doctor::findOrFail($id);
        $doctor->user()->delete(); // cascade
        session()->flash('success', 'Doctor removed.');
    }

    public function render()
    {
        $doctors = Doctor::with(['user', 'department'])
            ->when(
                $this->search,
                fn($q) =>
                $q->whereHas('user', fn($u) => $u->where('name', 'like', '%' . $this->search . '%'))
            )
            ->when($this->filterDepartment, fn($q) => $q->where('department_id', $this->filterDepartment))
            ->when($this->filterStatus !== '', fn($q) => $q->where('is_active', $this->filterStatus))
            ->paginate(10);

        return view('livewire.doctors.index', [
            'doctors' => $doctors,
            'departments' => Department::where('is_active', true)->get(),
        ])->layout('layouts.app');
    }
}
