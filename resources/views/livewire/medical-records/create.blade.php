<div class="max-w-3xl mx-auto">

    {{-- Header --}}
    <div class="flex items-center gap-3 mb-6">
        <a href="{{ route('appointments.index') }}" class="btn btn-ghost btn-sm btn-circle">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
            </svg>
        </a>
        <div>
            <h2 class="text-xl font-bold">Add Medical Record</h2>
            <p class="text-sm text-base-content/50">Appointment: <span class="font-mono text-primary">{{ $appointment->appointment_number }}</span></p>
        </div>
    </div>

    {{-- Appointment Info Banner --}}
    <div class="card bg-base-100 shadow-sm mb-5">
        <div class="card-body p-5">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                {{-- Patient --}}
                <div class="flex items-center gap-3">
                    <img src="{{ $appointment->patient->user->avatar_url }}"
                        class="w-10 h-10 rounded-full object-cover" alt="">
                    <div>
                        <p class="text-xs text-base-content/50">Patient</p>
                        <p class="font-semibold text-sm">{{ $appointment->patient->user->name }}</p>
                        <p class="text-xs font-mono text-primary">{{ $appointment->patient->patient_id }}</p>
                    </div>
                </div>

                {{-- Doctor --}}
                <div class="flex items-center gap-3">
                    <img src="{{ $appointment->doctor->user->avatar_url }}"
                        class="w-10 h-10 rounded-full object-cover" alt="">
                    <div>
                        <p class="text-xs text-base-content/50">Attending Doctor</p>
                        <p class="font-semibold text-sm">Dr. {{ $appointment->doctor->user->name }}</p>
                        <p class="text-xs text-base-content/50">{{ $appointment->doctor->specialization }}</p>
                    </div>
                </div>

                {{-- Date --}}
                <div>
                    <p class="text-xs text-base-content/50">Appointment Date</p>
                    <p class="font-semibold text-sm">{{ $appointment->appointment_date->format('d M Y') }}</p>
                    <p class="text-xs text-base-content/50">
                        {{ \Carbon\Carbon::parse($appointment->appointment_time)->format('h:i A') }}
                    </p>
                </div>

                {{-- Department --}}
                <div>
                    <p class="text-xs text-base-content/50">Department</p>
                    <p class="font-semibold text-sm">{{ $appointment->department->name }}</p>
                    @if ($appointment->patient->blood_group)
                        <span class="badge badge-error badge-sm mt-1">{{ $appointment->patient->blood_group }}</span>
                    @endif
                </div>
            </div>

            {{-- Symptoms if any --}}
            @if ($appointment->symptoms)
            <div class="mt-4 pt-4 border-t border-base-200">
                <p class="text-xs text-base-content/50 mb-1">Reported Symptoms</p>
                <p class="text-sm bg-warning/10 border border-warning/20 rounded-lg px-3 py-2 text-base-content">
                    {{ $appointment->symptoms }}
                </p>
            </div>
            @endif
        </div>
    </div>

    {{-- Medical Record Form --}}
    <div class="space-y-5">

        {{-- Diagnosis --}}
        <div class="card bg-base-100 shadow-sm">
            <div class="card-body p-6">
                <div class="flex items-center gap-2 mb-4">
                    <div class="w-7 h-7 bg-error/10 rounded-lg flex items-center justify-center">
                        <span class="text-error text-xs font-bold">Dx</span>
                    </div>
                    <h3 class="font-semibold text-sm uppercase tracking-wider text-base-content/70">Diagnosis</h3>
                </div>

                <div class="form-control">
                    <label class="label">
                        <span class="label-text font-medium">Primary Diagnosis <span class="text-error">*</span></span>
                        <span class="label-text-alt text-base-content/40">Be specific and thorough</span>
                    </label>
                    <textarea wire:model="diagnosis"
                        class="textarea textarea-bordered h-28 @error('diagnosis') textarea-error @enderror"
                        placeholder="Describe the diagnosis clearly. Include condition name, severity, and relevant findings..."></textarea>
                    @error('diagnosis')
                        <span class="text-error text-xs mt-1">{{ $message }}</span>
                    @enderror
                </div>
            </div>
        </div>

        {{-- Prescription --}}
        <div class="card bg-base-100 shadow-sm">
            <div class="card-body p-6">
                <div class="flex items-center gap-2 mb-4">
                    <div class="w-7 h-7 bg-primary/10 rounded-lg flex items-center justify-center">
                        <span class="text-primary text-xs font-bold">Rx</span>
                    </div>
                    <h3 class="font-semibold text-sm uppercase tracking-wider text-base-content/70">Prescription</h3>
                </div>

                <div class="form-control">
                    <label class="label">
                        <span class="label-text font-medium">Medications Prescribed</span>
                        <span class="label-text-alt text-base-content/40">Include dosage and duration</span>
                    </label>
                    <textarea wire:model="prescription"
                        class="textarea textarea-bordered h-32 font-mono text-sm"
                        placeholder="1. Medicine Name — 500mg — Twice daily — 7 days&#10;2. Medicine Name — 10mg — Once daily — 14 days&#10;..."></textarea>
                    <label class="label">
                        <span class="label-text-alt text-base-content/30">Format: Drug name — Dose — Frequency — Duration</span>
                    </label>
                </div>
            </div>
        </div>

        {{-- Treatment & Lab Tests --}}
        <div class="card bg-base-100 shadow-sm">
            <div class="card-body p-6">
                <div class="flex items-center gap-2 mb-4">
                    <div class="w-7 h-7 bg-success/10 rounded-lg flex items-center justify-center">
                        <span class="text-success text-xs font-bold">Tx</span>
                    </div>
                    <h3 class="font-semibold text-sm uppercase tracking-wider text-base-content/70">Treatment & Tests</h3>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="form-control">
                        <label class="label">
                            <span class="label-text font-medium">Treatment Plan</span>
                        </label>
                        <textarea wire:model="treatment"
                            class="textarea textarea-bordered h-28"
                            placeholder="Describe the treatment plan, procedures recommended, physiotherapy, rest, diet, lifestyle modifications..."></textarea>
                    </div>

                    <div class="form-control">
                        <label class="label">
                            <span class="label-text font-medium">Lab Tests / Investigations</span>
                        </label>
                        <textarea wire:model="lab_tests"
                            class="textarea textarea-bordered h-28"
                            placeholder="• Complete Blood Count (CBC)&#10;• Blood Sugar Fasting&#10;• Chest X-Ray&#10;• ECG&#10;..."></textarea>
                    </div>
                </div>
            </div>
        </div>

        {{-- Follow-Up & Notes --}}
        <div class="card bg-base-100 shadow-sm">
            <div class="card-body p-6">
                <div class="flex items-center gap-2 mb-4">
                    <div class="w-7 h-7 bg-info/10 rounded-lg flex items-center justify-center">
                        <span class="text-info text-xs font-bold">📋</span>
                    </div>
                    <h3 class="font-semibold text-sm uppercase tracking-wider text-base-content/70">Follow-Up & Notes</h3>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="form-control">
                        <label class="label">
                            <span class="label-text font-medium">Follow-Up Date</span>
                            <span class="label-text-alt text-base-content/40">If required</span>
                        </label>
                        <input wire:model="follow_up_date" type="date"
                            class="input input-bordered @error('follow_up_date') input-error @enderror"
                            min="{{ now()->addDay()->format('Y-m-d') }}">
                        @error('follow_up_date')
                            <span class="text-error text-xs mt-1">{{ $message }}</span>
                        @enderror
                        <label class="label">
                            <span class="label-text-alt text-base-content/30">Leave blank if no follow-up needed</span>
                        </label>
                    </div>

                    <div class="form-control">
                        <label class="label">
                            <span class="label-text font-medium">Additional Notes</span>
                        </label>
                        <textarea wire:model="notes"
                            class="textarea textarea-bordered"
                            rows="3"
                            placeholder="Any additional observations, patient advice, referrals..."></textarea>
                    </div>
                </div>
            </div>
        </div>

        {{-- Confirmation Notice --}}
        <div class="alert alert-warning">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.864-.833-2.634 0L4.168 16.5c-.77.833.192 2.5 1.732 2.5z"/>
            </svg>
            <div>
                <p class="font-medium text-sm">Once saved, the appointment will be marked as Completed</p>
                <p class="text-xs mt-0.5">Please review all entered information carefully before saving.</p>
            </div>
        </div>

        {{-- Form Actions --}}
        <div class="flex items-center justify-end gap-3 pb-6">
            <a href="{{ route('appointments.index') }}" class="btn btn-ghost">Cancel</a>
            <button wire:click="save"
                wire:loading.attr="disabled"
                class="btn btn-primary gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" wire:loading.remove>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <span wire:loading.remove>Save Medical Record</span>
                <span wire:loading>Saving Record...</span>
            </button>
        </div>
    </div>
</div>
