<?php

namespace App\Livewire\MedicalRecords;

use App\Models\MedicalRecord;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    public string $search = '';
    public ?int $viewingRecordId = null;

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function viewRecord(int $id): void
    {
        $this->viewingRecordId = $id;
    }

    public function closeModal(): void
    {
        $this->viewingRecordId = null;
    }

    public function render()
    {
        $records = MedicalRecord::with(['patient.user', 'doctor.user', 'appointment'])
            ->when(
                $this->search,
                fn($q) =>
                $q->whereHas(
                    'patient.user',
                    fn($u) =>
                    $u->where('name', 'like', '%' . $this->search . '%')
                )->orWhere('diagnosis', 'like', '%' . $this->search . '%')
            )
            ->latest()->paginate(10);

        $viewingRecord = $this->viewingRecordId
            ? MedicalRecord::with(['patient.user', 'doctor.user', 'appointment'])->find($this->viewingRecordId)
            : null;

        return view('livewire.medical-records.index', compact('records', 'viewingRecord'))
            ->layout('layouts.app');
    }
}
