<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Doctor extends Model
{
    protected $fillable = [
        'user_id',
        'department_id',
        'specialization',
        'qualification',
        'experience_years',
        'consultation_fee',
        'license_number',
        'bio',
        'available_days',
        'available_from',
        'available_to',
        'is_active',
    ];

    protected $casts = [
        'available_days' => 'array',
        'is_active' => 'boolean',
        'consultation_fee' => 'decimal:2',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    public function appointments()
    {
        return $this->hasMany(Appointment::class);
    }

    public function medicalRecords()
    {
        return $this->hasMany(MedicalRecord::class);
    }
}
