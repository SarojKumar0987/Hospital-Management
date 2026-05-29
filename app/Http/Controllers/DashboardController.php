<?php

namespace App\Http\Controllers;

use App\Models\{Patient, Doctor, Appointment, Invoice};

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_patients' => Patient::count(),
            'total_doctors' => Doctor::count(),
            'today_appointments' => Appointment::whereDate('appointment_date', today())->count(),
            'pending_appointments' => Appointment::where('status', 'pending')->count(),
            'monthly_revenue' => Invoice::where('status', 'paid')
                ->whereMonth('created_at', now()->month)->sum('total'),
        ];

        $recent_appointments = Appointment::with(['patient.user', 'doctor.user', 'department'])
            ->latest()->take(10)->get();

        $today_appointments = Appointment::with(['patient.user', 'doctor.user'])
            ->whereDate('appointment_date', today())
            ->orderBy('appointment_time')
            ->get();

        return view('dashboard', compact('stats', 'recent_appointments', 'today_appointments'));
    }
}
