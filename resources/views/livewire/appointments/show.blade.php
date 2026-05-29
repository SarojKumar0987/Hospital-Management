<div class="max-w-5xl mx-auto">

    {{-- Header --}}
    <div class="flex items-center justify-between mb-6">
        <div class="flex items-center gap-3">
            <a href="{{ route('appointments.index') }}" class="btn btn-ghost btn-sm btn-circle">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                </svg>
            </a>
            <div>
                <h2 class="text-xl font-bold">{{ $appointment->appointment_number }}</h2>
                <p class="text-sm text-base-content/50">
                    {{ $appointment->appointment_date->format('l, d M Y') }}
                    at {{ \Carbon\Carbon::parse($appointment->appointment_time)->format('h:i A') }}
                </p>
            </div>
        </div>

        {{-- Status Actions --}}
        <div class="flex items-center gap-2">
            @php
                $badgeClass = match($appointment->status) {
                    'pending'   => 'badge-warning',
                    'confirmed' => 'badge-info',
                    'completed' => 'badge-success',
                    'cancelled' => 'badge-error',
                    default     => 'badge-ghost',
                };
            @endphp
            <span class="badge {{ $badgeClass }} badge-lg capitalize">{{ $appointment->status }}</span>

            @if ($appointment->status === 'pending')
                <button wire:click="updateStatus('confirmed')" class="btn btn-info btn-sm">Confirm</button>
                <button wire:click="updateStatus('cancelled')" wire:confirm="Cancel this appointment?" class="btn btn-error btn-sm btn-outline">Cancel</button>
            @elseif ($appointment->status === 'confirmed')
                <button wire:click="updateStatus('cancelled')" wire:confirm="Cancel this appointment?" class="btn btn-error btn-sm btn-outline">Cancel</button>
            @endif
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        {{-- Left: Main Info --}}
        <div class="lg:col-span-2 space-y-5">

            {{-- Patient Info Card --}}
            <div class="card bg-base-100 shadow-sm">
                <div class="card-body p-6">
                    <h3 class="font-semibold mb-4 text-base-content/70 text-sm uppercase tracking-wider">Patient Information</h3>
                    <div class="flex items-start gap-4">
                        <img src="{{ $appointment->patient->user->avatar_url }}" class="w-16 h-16 rounded-full object-cover" alt="">
                        <div class="flex-1 grid grid-cols-2 gap-3">
                            <div>
                                <p class="text-xs text-base-content/50">Full Name</p>
                                <p class="font-semibold">{{ $appointment->patient->user->name }}</p>
                            </div>
                            <div>
                                <p class="text-xs text-base-content/50">Patient ID</p>
                                <p class="font-mono text-sm text-primary">{{ $appointment->patient->patient_id }}</p>
                            </div>
                            <div>
                                <p class="text-xs text-base-content/50">Phone</p>
                                <p class="text-sm">{{ $appointment->patient->user->phone }}</p>
                            </div>
                            <div>
                                <p class="text-xs text-base-content/50">Blood Group</p>
                                <p class="text-sm font-medium text-error">{{ $appointment->patient->blood_group ?? '—' }}</p>
                            </div>
                            <div>
                                <p class="text-xs text-base-content/50">Gender</p>
                                <p class="text-sm capitalize">{{ $appointment->patient->user->gender ?? '—' }}</p>
                            </div>
                            <div>
                                <p class="text-xs text-base-content/50">Age</p>
                                <p class="text-sm">
                                    {{ $appointment->patient->user->dob ? $appointment->patient->user->dob->age . ' years' : '—' }}
                                </p>
                            </div>
                        </div>
                    </div>
                    <div class="mt-4">
                        <a href="{{ route('patients.show', $appointment->patient) }}"
                            class="btn btn-ghost btn-xs">View Full Profile →</a>
                    </div>
                </div>
            </div>

            {{-- Doctor Info Card --}}
            <div class="card bg-base-100 shadow-sm">
                <div class="card-body p-6">
                    <h3 class="font-semibold mb-4 text-base-content/70 text-sm uppercase tracking-wider">Doctor Information</h3>
                    <div class="flex items-start gap-4">
                        <img src="{{ $appointment->doctor->user->avatar_url }}" class="w-16 h-16 rounded-full object-cover" alt="">
                        <div class="flex-1 grid grid-cols-2 gap-3">
                            <div>
                                <p class="text-xs text-base-content/50">Doctor Name</p>
                                <p class="font-semibold">Dr. {{ $appointment->doctor->user->name }}</p>
                            </div>
                            <div>
                                <p class="text-xs text-base-content/50">Department</p>
                                <p class="text-sm">{{ $appointment->department->name }}</p>
                            </div>
                            <div>
                                <p class="text-xs text-base-content/50">Specialization</p>
                                <p class="text-sm">{{ $appointment->doctor->specialization }}</p>
                            </div>
                            <div>
                                <p class="text-xs text-base-content/50">Qualification</p>
                                <p class="text-sm">{{ $appointment->doctor->qualification }}</p>
                            </div>
                            <div>
                                <p class="text-xs text-base-content/50">Experience</p>
                                <p class="text-sm">{{ $appointment->doctor->experience_years }} years</p>
                            </div>
                            <div>
                                <p class="text-xs text-base-content/50">Phone</p>
                                <p class="text-sm">{{ $appointment->doctor->user->phone }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Symptoms & Notes --}}
            @if ($appointment->symptoms || $appointment->notes)
            <div class="card bg-base-100 shadow-sm">
                <div class="card-body p-6">
                    <h3 class="font-semibold mb-4 text-base-content/70 text-sm uppercase tracking-wider">Clinical Notes</h3>
                    @if ($appointment->symptoms)
                    <div class="mb-4">
                        <p class="text-xs text-base-content/50 mb-1">Symptoms / Reason</p>
                        <div class="bg-base-200 rounded-lg p-3 text-sm">{{ $appointment->symptoms }}</div>
                    </div>
                    @endif
                    @if ($appointment->notes)
                    <div>
                        <p class="text-xs text-base-content/50 mb-1">Notes</p>
                        <div class="bg-base-200 rounded-lg p-3 text-sm">{{ $appointment->notes }}</div>
                    </div>
                    @endif
                </div>
            </div>
            @endif

            {{-- Medical Record --}}
            @if ($appointment->medicalRecord)
            <div class="card bg-base-100 shadow-sm border border-success/20">
                <div class="card-body p-6">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="font-semibold text-sm uppercase tracking-wider text-base-content/70">Medical Record</h3>
                        <span class="badge badge-success badge-sm">Completed</span>
                    </div>
                    <div class="space-y-3">
                        <div>
                            <p class="text-xs text-base-content/50 mb-1">Diagnosis</p>
                            <div class="bg-base-200 rounded-lg p-3 text-sm">{{ $appointment->medicalRecord->diagnosis }}</div>
                        </div>
                        @if ($appointment->medicalRecord->prescription)
                        <div>
                            <p class="text-xs text-base-content/50 mb-1">Prescription</p>
                            <div class="bg-base-200 rounded-lg p-3 text-sm whitespace-pre-line">{{ $appointment->medicalRecord->prescription }}</div>
                        </div>
                        @endif
                        @if ($appointment->medicalRecord->follow_up_date)
                        <div class="flex items-center gap-2">
                            <span class="text-xs text-base-content/50">Follow-Up:</span>
                            <span class="badge badge-info badge-sm">{{ $appointment->medicalRecord->follow_up_date->format('d M Y') }}</span>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
            @elseif ($appointment->status === 'confirmed')
            <div class="card bg-base-100 shadow-sm border border-dashed border-base-300">
                <div class="card-body p-6 text-center">
                    <p class="text-base-content/50 text-sm mb-3">No medical record added yet</p>
                    <a href="{{ route('medical-records.create', $appointment) }}" class="btn btn-primary btn-sm mx-auto">
                        + Add Medical Record
                    </a>
                </div>
            </div>
            @endif
        </div>

        {{-- Right: Summary Panel --}}
        <div class="space-y-4">

            {{-- Appointment Details --}}
            <div class="card bg-base-100 shadow-sm">
                <div class="card-body p-5">
                    <p class="text-xs text-base-content/50 uppercase tracking-wider mb-3">Appointment Details</p>
                    <div class="space-y-3 text-sm">
                        <div class="flex justify-between">
                            <span class="text-base-content/60">Date</span>
                            <span class="font-medium">{{ $appointment->appointment_date->format('d M Y') }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-base-content/60">Time</span>
                            <span class="font-medium">{{ \Carbon\Carbon::parse($appointment->appointment_time)->format('h:i A') }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-base-content/60">Type</span>
                            <span class="badge badge-ghost badge-sm capitalize">{{ str_replace('_', ' ', $appointment->type) }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-base-content/60">Department</span>
                            <span>{{ $appointment->department->name }}</span>
                        </div>
                        <div class="divider my-1"></div>
                        <div class="flex justify-between font-bold">
                            <span>Consultation Fee</span>
                            <span class="text-primary">₹{{ number_format($appointment->fee, 2) }}</span>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Invoice Card --}}
            <div class="card bg-base-100 shadow-sm">
                <div class="card-body p-5">
                    <p class="text-xs text-base-content/50 uppercase tracking-wider mb-3">Billing</p>
                    @if ($appointment->invoice)
                        <div class="space-y-2 text-sm">
                            <div class="flex justify-between">
                                <span class="text-base-content/60">Invoice #</span>
                                <span class="font-mono text-xs text-primary">{{ $appointment->invoice->invoice_number }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-base-content/60">Total</span>
                                <span class="font-bold">₹{{ number_format($appointment->invoice->total, 2) }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-base-content/60">Status</span>
                                @php
                                    $invBadge = match($appointment->invoice->status) {
                                        'paid'    => 'badge-success',
                                        'partial' => 'badge-warning',
                                        'unpaid'  => 'badge-error',
                                        default   => 'badge-ghost',
                                    };
                                @endphp
                                <span class="badge {{ $invBadge }} badge-sm capitalize">{{ $appointment->invoice->status }}</span>
                            </div>
                        </div>
                        <a href="{{ route('invoices.show', $appointment->invoice) }}"
                            class="btn btn-ghost btn-xs mt-3">View Invoice →</a>
                    @elseif ($appointment->status === 'completed')
                        <p class="text-sm text-base-content/50 mb-3">No invoice yet</p>
                        <a href="{{ route('invoices.create', $appointment) }}" class="btn btn-primary btn-sm w-full">
                            Create Invoice
                        </a>
                    @else
                        <p class="text-sm text-base-content/40">Invoice available after completion</p>
                    @endif
                </div>
            </div>

            {{-- Timestamps --}}
            <div class="card bg-base-100 shadow-sm">
                <div class="card-body p-5">
                    <p class="text-xs text-base-content/50 uppercase tracking-wider mb-3">Record Info</p>
                    <div class="space-y-2 text-xs text-base-content/60">
                        <div class="flex justify-between">
                            <span>Created</span>
                            <span>{{ $appointment->created_at->format('d M Y, h:i A') }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span>Updated</span>
                            <span>{{ $appointment->updated_at->diffForHumans() }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
