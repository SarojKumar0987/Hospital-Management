<?php

namespace Database\Seeders;

use App\Models\Department;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DepartmentSeeder extends Seeder
{
    public function run(): void
    {
        $departments = [
            ['name' => 'Cardiology', 'icon' => '❤️'],
            ['name' => 'Neurology', 'icon' => '🧠'],
            ['name' => 'Orthopedics', 'icon' => '🦴'],
            ['name' => 'Pediatrics', 'icon' => '👶'],
            ['name' => 'Dermatology', 'icon' => '🩺'],
            ['name' => 'Ophthalmology', 'icon' => '👁️'],
            ['name' => 'Gynecology', 'icon' => '🌸'],
            ['name' => 'Emergency', 'icon' => '🚨'],
        ];

        foreach ($departments as $dept) {
            Department::create([
                'name' => $dept['name'],
                'slug' => Str::slug($dept['name']),
                'icon' => $dept['icon'],
                'is_active' => true,
            ]);
        }
    }
}
