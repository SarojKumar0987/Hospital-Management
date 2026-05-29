<?php

namespace App\Livewire\Patients;

use App\Models\{User, Patient};
use Illuminate\Support\Facades\{Hash, DB};
use Livewire\Component;

class Create extends Component
{
    public string $name = '';
    public string $email = '';
    public string $password = '';
    public string $phone = '';
    public string $gender = '';
    public string $dob = '';
    public string $address = '';

    public string $blood_group = '';
    public string $height = '';
    public string $weight = '';
    public string $allergies = '';
    public string $medical_history = '';
    public string $emergency_contact_name = '';
    public string $emergency_contact_phone = '';

    protected $rules = [
        'name' => 'required|string|max:255',
        'email' => 'required|email|unique:users,email',
        'password' => 'required|min:8',
        'phone' => 'required|string|max:20',
        'gender' => 'required|in:male,female,other',
        'dob' => 'required|date',
    ];

    private function generatePatientId(): string
    {
        $last = Patient::latest()->first();
        $next = $last ? (int) substr($last->patient_id, 4) + 1 : 1;
        return 'PAT-' . str_pad($next, 4, '0', STR_PAD_LEFT);
    }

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
                'dob' => $this->dob,
                'address' => $this->address,
            ]);
            $user->assignRole('patient');

            Patient::create([
                'user_id' => $user->id,
                'patient_id' => $this->generatePatientId(),
                'blood_group' => $this->blood_group,
                'height' => $this->height ?: null,
                'weight' => $this->weight ?: null,
                'allergies' => $this->allergies,
                'medical_history' => $this->medical_history,
                'emergency_contact_name' => $this->emergency_contact_name,
                'emergency_contact_phone' => $this->emergency_contact_phone,
            ]);
        });

        session()->flash('success', 'Patient registered successfully.');
        $this->redirect(route('patients.index'));
    }

    public function render()
    {
        return view('livewire.patients.create')->layout('layouts.app');
    }
}
