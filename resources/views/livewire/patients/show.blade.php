<div class="max-w-5xl mx-auto">

    {{-- Header --}}
    <div class="flex items-center gap-4 mb-6">
        <a href="{{ route('patients.index') }}" class="btn btn-ghost btn-sm btn-circle">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
            </svg>
        </a>
        <div class="flex items-center gap-4 flex-1">
            <img src="{{ $patient->user->avatar_url }}" class="w-14 h-14 rounded-full object-cover" alt="">
            <div>
                <h2 class="text-xl font-bold">{{ $patient->user->name }}</h2>
                <div class="flex items-center gap-2 mt-1">
                    <span class="font-mono text-xs bg-primary/10 text-primary px-2 py-0.5 rounded">{{ $patient->patient_id }}</span>
                    @if ($patient->blood_group)
                    <span class="badge badge-error badge-sm">{{ $patient->blood_group }}</span>
                    @endif
                    <span class="badge badge-ghost badge-sm capitalize">{{ $patient->user->gender ?? 'N/A' }}</span>
                </div>
            </div>
        </div>
        <a href="{{ route('appointments.create') }}" class="btn btn-primary btn-sm">+ Book Appointment</a>
    </div>

    {{-- Tabs --}}
    <div class="tabs tabs-boxed bg-base-100 shadow-sm mb-5 p-1 w-fit">
        @foreach (['overview' => 'Overview', 'appointments' => 'Appointments', 'records' => 'Medical Records', 'billing' => 'Billing'] as $tab => $label)
        <button wire:click="setTab('{{ $tab }}')"
            class="tab {{ $activeTab === $tab ? 'tab-active' : '' }}">
            {{ $label }}
            @if ($tab === 'appointments')
                <span class="badge badge-sm ml-1">{{ $patient->appointments->count() }}</span>
            @endif
        </button>
        @endforeach
    </div>

    {{-- Overview Tab --}}
    @if ($activeTab === 'overview')
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">
        <div class="lg:col-span-2 card bg-base-100 shadow-sm">
            <div class="card-body p-6">
                <h3 class="font-semibold mb-4 text-sm uppercase tracking-wider text-base-content/60">Personal Information</h3>
                <div class="grid grid-cols-2 gap-4 text-sm">
                    <div>
                        <p class="text-base-content/50 text-xs mb-1">Full Name</p>
                        <p class="font-medium">{{ $patient->user->name }}</p>
                    </div>
                    <div>
                        <p class="text-base-content/50 text-xs mb-1">Email</p>
                        <p class="font-medium">{{ $patient->user->email }}</p>
                    </div>
                    <div>
                        <p class="text-base-content/50 text-xs mb-1">Phone</p>
                        <p class="font-medium">{{ $patient->user->phone ?? '—' }}</p>
                    </div>
                    <div>
                        <p class="text-base-content/50 text-xs mb-1">Date of Birth</p>
                        <p class="font-medium">
                            {{ $patient->user->dob ? $patient->user->dob->format('d M Y') . ' (' . $patient->user->dob->age . ' yrs)' : '—' }}
                        </p>
                    </div>
                    <div>
                        <p class="text-base-content/50 text-xs mb-1">Gender</p>
                        <p class="font-medium capitalize">{{ $patient->user->gender ?? '—' }}</p>
                    </div>
                    <div>
                        <p class="text-base-content/50 text-xs mb-1">Blood Group</p>
                        <p class="font-bold text-error">{{ $patient->blood_group ?? '—' }}</p>
                    </div>
                    <div class="col-span-2">
                        <p class="text-base-content/50 text-xs mb-1">Address</p>
                        <p class="font-medium">{{ $patient->user->address ?? '—' }}</p>
                    </div>
                </div>

                <div class="divider"></div>

                <h3 class="font-semibold mb-4 text-sm uppercase tracking-wider text-base-content/60">Medical Information</h3>
                <div class="grid grid-cols-2 gap-4 text-sm">
                    <div>
                        <p class="text-base-content/50 text-xs mb-1">Height</p>
                        <p class="font-medium">{{ $patient->height ? $patient->height . ' cm' : '—' }}</p>
                    </div>
                    <div>
                        <p class="text-base-content/50 text-xs mb-1">Weight</p>
                        <p class="font-medium">{{ $patient->weight ? $patient->weight . ' kg' : '—' }}</p>
                    </div>
                    @if ($patient->allergies)
                    <div class="col-span-2">
                        <p class="text-base-content/50 text-xs mb-1">Allergies</p>
                        <div class="bg-error/10 border border-error/20 rounded-lg p-3 text-error text-sm">
                            {{ $patient->allergies }}
                        </div>
                    </div>
                    @endif
                    @if ($patient->medical_history)
                    <div class="col-span-2">
                        <p class="text-base-content/50 text-xs mb-1">Medical History</p>
                        <div class="bg-base-200 rounded-lg p-3 text-sm">{{ $patient->medical_history }}</div>
                    </div>
                    @endif
                </div>
            </div>
        </div>

        <div class="space-y-4">
            {{-- Stats --}}
            <div class="card bg-base-100 shadow-sm">
                <div class="card-body p-5">
                    <p class="text-xs uppercase tracking-wider text-base-content/50 mb-3">Quick Stats</p>
                    <div class="space-y-3">
                        <div class="flex justify-between text-sm">
                            <span class="text-base-content/60">Total Visits</span>
                            <span class="font-bold text-primary">{{ $patient->appointments->count() }}</span>
                        </div>
                        <div class="flex justify-between text-sm">
                            <span class="text-base-content/60">Medical Records</span>
                            <span class="font-bold">{{ $patient->medicalRecords->count() }}</span>
                        </div>
                        <div class="flex justify-between text-sm">
                            <span class="text-base-content/60">Total Billed</span>
                            <span class="font-bold text-success">₹{{ number_format($patient->invoices->sum('total')) }}</span>
                        </div>
                        <div class="flex justify-between text-sm">
                            <span class="text-base-content/60">Pending Dues</span>
                            <span class="font-bold text-error">
                                ₹{{ number_format($patient->invoices->where('status', '!=', 'paid')->sum(fn($i) => $i->total - $i->paid_amount)) }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Emergency Contact --}}
            <div class="card bg-base-100 shadow-sm">
                <div class="card-body p-5">
                    <p class="text-xs uppercase tracking-wider text-base-content/50 mb-3">Emergency Contact</p>
                    @if ($patient->emergency_contact_name)
                    <p class="font-semibold text-sm">{{ $patient->emergency_contact_name }}</p>
                    <p class="text-sm text-base-content/60">{{ $patient->emergency_contact_phone }}</p>
                    @else
                    <p class="text-sm text-base-content/40">Not provided</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
    @endif

    {{-- Appointments Tab --}}
    @if ($activeTab === 'appointments')
    <div class="card bg-base-100 shadow-sm">
        <div class="overflow-x-auto">
            <table class="table">
                <thead>
                    <tr class="bg-base-200 text-xs uppercase text-base-content/60">
                        <th>Appointment #</th>
                        <th>Doctor</th>
                        <th>Department</th>
                        <th>Date & Time</th>
                        <th>Type</th>
                        <th>Status</th>
                        <th>Fee</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($patient->appointments->sortByDesc('appointment_date') as $apt)
                    @php
                        $badgeClass = match($apt->status) {
                            'pending'   => 'badge-warning',
                            'confirmed' => 'badge-info',
                            'completed' => 'badge-success',
                            'cancelled' => 'badge-error',
                            default     => 'badge-ghost',
                        };
                    @endphp
                    <tr class="hover">
                        <td class="font-mono text-xs text-primary">{{ $apt->appointment_number }}</td>
                        <td class="text-sm">Dr. {{ $apt->doctor->user->name }}</td>
                        <td class="text-sm">{{ $apt->department->name }}</td>
                        <td>
                            <p class="text-sm">{{ $apt->appointment_date->format('d M Y') }}</p>
                            <p class="text-xs text-base-content/50">{{ \Carbon\Carbon::parse($apt->appointment_time)->format('h:i A') }}</p>
                        </td>
                        <td><span class="badge badge-ghost badge-sm capitalize">{{ str_replace('_', ' ', $apt->type) }}</span></td>
                        <td><span class="badge badge-sm {{ $badgeClass }} capitalize">{{ $apt->status }}</span></td>
                        <td class="font-medium">₹{{ number_format($apt->fee, 2) }}</td>
                        <td>
                            <a href="{{ route('appointments.show', $apt) }}" class="btn btn-ghost btn-xs">View</a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center py-8 text-base-content/50">No appointments found</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @endif

    {{-- Medical Records Tab --}}
    @if ($activeTab === 'records')
    <div class="space-y-4">
        @forelse ($patient->medicalRecords->sortByDesc('created_at') as $record)
        <div class="card bg-base-100 shadow-sm">
            <div class="card-body p-6">
                <div class="flex items-start justify-between mb-3">
                    <div>
                        <p class="font-semibold">{{ $record->appointment->appointment_date->format('d M Y') }}</p>
                        <p class="text-sm text-base-content/60">Dr. {{ $record->doctor->user->name }}</p>
                    </div>
                    @if ($record->follow_up_date)
                    <span class="badge badge-info badge-sm">Follow-up: {{ $record->follow_up_date->format('d M Y') }}</span>
                    @endif
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <p class="text-xs text-base-content/50 mb-1">Diagnosis</p>
                        <p class="text-sm bg-base-200 rounded p-2">{{ $record->diagnosis }}</p>
                    </div>
                    @if ($record->prescription)
                    <div>
                        <p class="text-xs text-base-content/50 mb-1">Prescription</p>
                        <p class="text-sm bg-base-200 rounded p-2 whitespace-pre-line">{{ $record->prescription }}</p>
                    </div>
                    @endif
                </div>
            </div>
        </div>
        @empty
        <div class="card bg-base-100 shadow-sm">
            <div class="card-body text-center py-12">
                <p class="text-base-content/50">No medical records found</p>
            </div>
        </div>
        @endforelse
    </div>
    @endif

    {{-- Billing Tab --}}
    @if ($activeTab === 'billing')
    <div class="card bg-base-100 shadow-sm">
        <div class="overflow-x-auto">
            <table class="table">
                <thead>
                    <tr class="bg-base-200 text-xs uppercase text-base-content/60">
                        <th>Invoice #</th>
                        <th>Date</th>
                        <th>Total</th>
                        <th>Paid</th>
                        <th>Balance</th>
                        <th>Status</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($patient->invoices->sortByDesc('created_at') as $invoice)
                    @php
                        $badgeClass = match($invoice->status) {
                            'paid'      => 'badge-success',
                            'partial'   => 'badge-warning',
                            'unpaid'    => 'badge-error',
                            'cancelled' => 'badge-ghost',
                            default     => 'badge-ghost',
                        };
                    @endphp
                    <tr class="hover">
                        <td class="font-mono text-xs text-primary">{{ $invoice->invoice_number }}</td>
                        <td class="text-sm">{{ $invoice->created_at->format('d M Y') }}</td>
                        <td class="font-semibold">₹{{ number_format($invoice->total, 2) }}</td>
                        <td class="text-success">₹{{ number_format($invoice->paid_amount, 2) }}</td>
                        <td class="{{ ($invoice->total - $invoice->paid_amount) > 0 ? 'text-error font-medium' : 'text-base-content/40' }}">
                            ₹{{ number_format($invoice->total - $invoice->paid_amount, 2) }}
                        </td>
                        <td><span class="badge badge-sm {{ $badgeClass }} capitalize">{{ $invoice->status }}</span></td>
                        <td>
                            <a href="{{ route('invoices.show', $invoice) }}" class="btn btn-ghost btn-xs">View</a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center py-8 text-base-content/50">No invoices found</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @endif

</div>
