<div class="max-w-3xl mx-auto">
    <div class="mb-6">
        <h2 class="text-xl font-bold">Book Appointment</h2>
        <p class="text-sm text-base-content/50">Schedule a new patient appointment</p>
    </div>

    <div class="card bg-base-100 shadow-sm">
        <div class="card-body p-6 space-y-5">
            <!-- Patient & Department Row -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div class="form-control">
                    <label class="label"><span class="label-text font-medium">Patient *</span></label>
                    <select wire:model.live="patient_id" class="select select-bordered">
                        <option value="">Select patient</option>
                        @foreach ($patients as $patient)
                            <option value="{{ $patient->id }}">{{ $patient->user->name }} ({{ $patient->patient_id }})</option>
                        @endforeach
                    </select>
                    @error('patient_id') <span class="text-error text-xs mt-1">{{ $message }}</span> @enderror
                </div>

                <div class="form-control">
                    <label class="label"><span class="label-text font-medium">Department *</span></label>
                    <select wire:model.live="department_id" class="select select-bordered">
                        <option value="">Select department</option>
                        @foreach ($departments as $dept)
                            <option value="{{ $dept->id }}">{{ $dept->icon }} {{ $dept->name }}</option>
                        @endforeach
                    </select>
                    @error('department_id') <span class="text-error text-xs mt-1">{{ $message }}</span> @enderror
                </div>
            </div>

            <!-- Doctor -->
            <div class="form-control">
                <label class="label"><span class="label-text font-medium">Doctor *</span></label>
                <select wire:model.live="doctor_id" class="select select-bordered" {{ !$department_id ? 'disabled' : '' }}>
                    <option value="">{{ $department_id ? 'Select doctor' : 'Select department first' }}</option>
                    @foreach ($doctors as $doctor)
                        <option value="{{ $doctor->id }}">Dr. {{ $doctor->user->name }} — {{ $doctor->specialization }}</option>
                    @endforeach
                </select>
                @error('doctor_id') <span class="text-error text-xs mt-1">{{ $message }}</span> @enderror
            </div>

            <!-- Date & Time -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div class="form-control">
                    <label class="label"><span class="label-text font-medium">Date *</span></label>
                    <input wire:model="appointment_date" type="date"
                        min="{{ now()->format('Y-m-d') }}"
                        class="input input-bordered">
                    @error('appointment_date') <span class="text-error text-xs mt-1">{{ $message }}</span> @enderror
                </div>
                <div class="form-control">
                    <label class="label"><span class="label-text font-medium">Time *</span></label>
                    <input wire:model="appointment_time" type="time" class="input input-bordered">
                    @error('appointment_time') <span class="text-error text-xs mt-1">{{ $message }}</span> @enderror
                </div>
            </div>

            <!-- Type & Fee -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div class="form-control">
                    <label class="label"><span class="label-text font-medium">Type *</span></label>
                    <select wire:model="type" class="select select-bordered">
                        <option value="regular">Regular</option>
                        <option value="emergency">Emergency</option>
                        <option value="follow_up">Follow Up</option>
                    </select>
                </div>
                <div class="form-control">
                    <label class="label"><span class="label-text font-medium">Fee (₹) *</span></label>
                    <input wire:model="fee" type="number" class="input input-bordered" placeholder="0.00">
                    @error('fee') <span class="text-error text-xs mt-1">{{ $message }}</span> @enderror
                </div>
            </div>

            <!-- Symptoms -->
            <div class="form-control">
                <label class="label"><span class="label-text font-medium">Symptoms / Reason</span></label>
                <textarea wire:model="symptoms" class="textarea textarea-bordered" rows="3"
                    placeholder="Describe symptoms or reason for visit..."></textarea>
            </div>

            <!-- Notes -->
            <div class="form-control">
                <label class="label"><span class="label-text font-medium">Additional Notes</span></label>
                <textarea wire:model="notes" class="textarea textarea-bordered" rows="2"></textarea>
            </div>

            <!-- Actions -->
            <div class="flex items-center justify-end gap-3 pt-2">
                <a href="{{ route('appointments.index') }}" class="btn btn-ghost">Cancel</a>
                <button wire:click="save" class="btn btn-primary">Book Appointment</button>
            </div>
        </div>
    </div>
</div>
