<x-app-layout>
    <x-slot name="header">Dashboard</x-slot>

    <!-- Stats Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-5 gap-5 mb-8">
        <div class="card bg-base-100 shadow-sm">
            <div class="card-body p-5">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-xs text-base-content/50 font-medium uppercase tracking-wider">Total Patients</p>
                        <p class="text-3xl font-bold text-primary mt-1">{{ $stats['total_patients'] }}</p>
                    </div>
                    <div class="w-12 h-12 bg-primary/10 rounded-xl flex items-center justify-center text-2xl">🧑‍🤝‍🧑</div>
                </div>
            </div>
        </div>
        <div class="card bg-base-100 shadow-sm">
            <div class="card-body p-5">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-xs text-base-content/50 font-medium uppercase tracking-wider">Total Doctors</p>
                        <p class="text-3xl font-bold text-secondary mt-1">{{ $stats['total_doctors'] }}</p>
                    </div>
                    <div class="w-12 h-12 bg-secondary/10 rounded-xl flex items-center justify-center text-2xl">👨‍⚕️</div>
                </div>
            </div>
        </div>
        <div class="card bg-base-100 shadow-sm">
            <div class="card-body p-5">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-xs text-base-content/50 font-medium uppercase tracking-wider">Today Appointments</p>
                        <p class="text-3xl font-bold text-accent mt-1">{{ $stats['today_appointments'] }}</p>
                    </div>
                    <div class="w-12 h-12 bg-accent/10 rounded-xl flex items-center justify-center text-2xl">📅</div>
                </div>
            </div>
        </div>
        <div class="card bg-base-100 shadow-sm">
            <div class="card-body p-5">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-xs text-base-content/50 font-medium uppercase tracking-wider">Pending</p>
                        <p class="text-3xl font-bold text-warning mt-1">{{ $stats['pending_appointments'] }}</p>
                    </div>
                    <div class="w-12 h-12 bg-warning/10 rounded-xl flex items-center justify-center text-2xl">⏳</div>
                </div>
            </div>
        </div>
        <div class="card bg-base-100 shadow-sm">
            <div class="card-body p-5">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-xs text-base-content/50 font-medium uppercase tracking-wider">Monthly Revenue</p>
                        <p class="text-3xl font-bold text-success mt-1">₹{{ number_format($stats['monthly_revenue']) }}</p>
                    </div>
                    <div class="w-12 h-12 bg-success/10 rounded-xl flex items-center justify-center text-2xl">💰</div>
                </div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">
        <!-- Recent Appointments -->
        <div class="xl:col-span-2 card bg-base-100 shadow-sm">
            <div class="card-body p-5">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="font-semibold text-base-content">Recent Appointments</h3>
                    <a href="{{ route('appointments.index') }}" class="btn btn-ghost btn-xs">View all →</a>
                </div>
                <div class="overflow-x-auto">
                    <table class="table table-sm">
                        <thead>
                            <tr class="text-xs text-base-content/50">
                                <th>Patient</th>
                                <th>Doctor</th>
                                <th>Date</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($recent_appointments as $apt)
                            <tr>
                                <td class="font-medium">{{ $apt->patient->user->name }}</td>
                                <td>Dr. {{ $apt->doctor->user->name }}</td>
                                <td class="text-xs">{{ $apt->appointment_date->format('d M Y') }}</td>
                                <td>
                                    <span class="badge badge-sm {{ $apt->status_badge }}">
                                        {{ ucfirst($apt->status) }}
                                    </span>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Today's Schedule -->
        <div class="card bg-base-100 shadow-sm">
            <div class="card-body p-5">
                <h3 class="font-semibold mb-4">Today's Schedule</h3>
                @forelse ($today_appointments as $apt)
                <div class="flex items-start gap-3 py-2 border-b border-base-200 last:border-0">
                    <div class="text-xs text-center bg-primary/10 text-primary rounded-lg px-2 py-1 font-mono whitespace-nowrap">
                        {{ \Carbon\Carbon::parse($apt->appointment_time)->format('h:i A') }}
                    </div>
                    <div>
                        <p class="text-sm font-medium">{{ $apt->patient->user->name }}</p>
                        <p class="text-xs text-base-content/50">Dr. {{ $apt->doctor->user->name }}</p>
                    </div>
                </div>
                @empty
                <p class="text-sm text-base-content/50 text-center py-8">No appointments today</p>
                @endforelse
            </div>
        </div>
    </div>
</x-app-layout>
