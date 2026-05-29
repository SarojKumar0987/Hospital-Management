<?php

namespace App\Livewire\Doctors;

use App\Models\{User, Doctor, Department};
use Illuminate\Support\Facades\{Hash, DB};
use Livewire\Component;

class Create extends Component
{
    // User fields
    public string $name = '';
    public string $email = '';
    public string $password = '';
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

    protected $rules = [
        'name' => 'required|string|max:255',
        'email' => 'required|email|unique:users,email',
        'password' => 'required|min:8',
        'phone' => 'required|string|max:20',
        'gender' => 'required|in:male,female,other',
        'department_id' => 'required|exists:departments,id',
        'specialization' => 'required|string|max:255',
        'qualification' => 'required|string|max:255',
        'experience_years' => 'required|integer|min:0',
        'consultation_fee' => 'required|numeric|min:0',
        'license_number' => 'required|string|unique:doctors,license_number',
    ];

    public function save(): void
    {
        $this->validate();

        DB::transaction(function () {
            $user = User::create([
                'name' => $this->name,
                'email' => $this->email,
                'password' => Hash::make($this->password),
                'phone' => $this->phone,
                'gender' => $this->gender,
                'dob' => $this->dob ?: null,
                'address' => $this->address,
            ]);
            $user->assignRole('doctor');

            Doctor::create([
                'user_id' => $user->id,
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
            ]);
        });

        session()->flash('success', 'Doctor created successfully.');
        $this->redirect(route('doctors.index'));
    }

    public function render()
    {
        return view('livewire.doctors.create', [
            'departments' => Department::where('is_active', true)->get(),
        ])->layout('layouts.app');
    }
}
