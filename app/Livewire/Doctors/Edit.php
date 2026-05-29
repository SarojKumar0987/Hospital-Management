<?php

namespace App\Livewire\Doctors;

use App\Models\{Doctor, Department};
use Livewire\Component;

class Edit extends Component
{
    public Doctor $doctor;

    // User fields
    public string $name = '';
    public string $email = '';
    public string $phone = '';
    public string $gender = '';
    public string $dob = '';
    public string $address = '';

    // Doctor fields
    public string $department_id = '';
    public string $specialization = '';
    public string $qualification = '';
    public int $experience_years = 0;
    public string $consultation_fee = '';
    public string $license_number = '';
    public string $bio = '';
    public array $available_days = [];
    public string $available_from = '';
    public string $available_to = '';
    public bool $is_active = true;

    public function mount(Doctor $doctor): void
    {
        $this->doctor = $doctor->load('user');

        // User fields
        $this->name = $doctor->user->name;
        $this->email = $doctor->user->email;
        $this->phone = $doctor->user->phone ?? '';
        $this->gender = $doctor->user->gender ?? '';
        $this->dob = $doctor->user->dob?->format('Y-m-d') ?? '';
        $this->address = $doctor->user->address ?? '';

        // Doctor fields
        $this->department_id = $doctor->department_id;
        $this->specialization = $doctor->specialization;
        $this->qualification = $doctor->qualification;
        $this->experience_years = $doctor->experience_years;
        $this->consultation_fee = $doctor->consultation_fee;
        $this->license_number = $doctor->license_number;
        $this->bio = $doctor->bio ?? '';
        $this->available_days = $doctor->available_days ?? [];
        $this->available_from = $doctor->available_from ?? '';
        $this->available_to = $doctor->available_to ?? '';
        $this->is_active = $doctor->is_active;
    }

    protected function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $this->doctor->user_id,
            'phone' => 'required|string|max:20',
            'gender' => 'required|in:male,female,other',
            'department_id' => 'required|exists:departments,id',
            'specialization' => 'required|string|max:255',
            'qualification' => 'required|string|max:255',
            'experience_years' => 'required|integer|min:0',
            'consultation_fee' => 'required|numeric|min:0',
            'license_number' => 'required|string|unique:doctors,license_number,' . $this->doctor->id,
        ];
    }

    public function save(): void
    {
        $this->validate();

        $this->doctor->user->update([
            'name' => $this->name,
            'email' => $this->email,
            'phone' => $this->phone,
            'gender' => $this->gender,
            'dob' => $this->dob ?: null,
            'address' => $this->address,
        ]);

        $this->doctor->update([
            'department_id' => $this->department_id,
            'specialization' => $this->specialization,
            'qualification' => $this->qualification,
            'experience_years' => $this->experience_years,
            'consultation_fee' => $this->consultation_fee,
            'license_number' => $this->license_number,
            'bio' => $this->bio,
            'available_days' => $this->available_days,
            'available_from' => $this->available_from ?: null,
            'available_to' => $this->available_to ?: null,
            'is_active' => $this->is_active,
        ]);

        session()->flash('success', 'Doctor updated successfully.');
        $this->redirect(route('doctors.index'));
    }

    public function render()
    {
        return view('livewire.doctors.edit', [
            'departments' => Department::where('is_active', true)->get(),
        ])->layout('layouts.app');
    }
}
