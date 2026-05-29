<div class="max-w-3xl mx-auto">
    {{-- Page Header --}}
    <div class="flex items-center gap-3 mb-6">
        <a href="{{ route('patients.index') }}" class="btn btn-ghost btn-sm btn-circle">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
            </svg>
        </a>
        <div>
            <h2 class="text-xl font-bold">Register New Patient</h2>
            <p class="text-sm text-base-content/50">Fill in all required details to register a patient</p>
        </div>
    </div>

    <div class="space-y-5">

        {{-- Section 1: Personal Information --}}
        <div class="card bg-base-100 shadow-sm">
            <div class="card-body p-6">
                <div class="flex items-center gap-2 mb-5">
                    <div class="w-8 h-8 bg-primary/10 rounded-lg flex items-center justify-center">
                        <span class="text-primary font-bold text-sm">1</span>
                    </div>
                    <div>
                        <h3 class="font-semibold text-sm uppercase tracking-wider text-base-content/70">Personal Information</h3>
                        <p class="text-xs text-base-content/40">Basic patient details and login credentials</p>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="form-control">
                        <label class="label"><span class="label-text font-medium">Full Name <span class="text-error">*</span></span></label>
                        <input wire:model="name" type="text"
                            class="input input-bordered @error('name') input-error @enderror"
                            placeholder="Patient full name">
                        @error('name') <span class="text-error text-xs mt-1">{{ $message }}</span> @enderror
                    </div>

                    <div class="form-control">
                        <label class="label"><span class="label-text font-medium">Email Address <span class="text-error">*</span></span></label>
                        <input wire:model="email" type="email"
                            class="input input-bordered @error('email') input-error @enderror"
                            placeholder="patient@email.com">
                        @error('email') <span class="text-error text-xs mt-1">{{ $message }}</span> @enderror
                    </div>

                    <div class="form-control">
                        <label class="label"><span class="label-text font-medium">Password <span class="text-error">*</span></span></label>
                        <input wire:model="password" type="password"
                            class="input input-bordered @error('password') input-error @enderror"
                            placeholder="Min. 8 characters">
                        @error('password') <span class="text-error text-xs mt-1">{{ $message }}</span> @enderror
                    </div>

                    <div class="form-control">
                        <label class="label"><span class="label-text font-medium">Phone Number <span class="text-error">*</span></span></label>
                        <input wire:model="phone" type="text"
                            class="input input-bordered @error('phone') input-error @enderror"
                            placeholder="+91 99999 99999">
                        @error('phone') <span class="text-error text-xs mt-1">{{ $message }}</span> @enderror
                    </div>

                    <div class="form-control">
                        <label class="label"><span class="label-text font-medium">Gender <span class="text-error">*</span></span></label>
                        <select wire:model="gender" class="select select-bordered @error('gender') select-error @enderror">
                            <option value="">Select gender</option>
                            <option value="male">Male</option>
                            <option value="female">Female</option>
                            <option value="other">Other</option>
                        </select>
                        @error('gender') <span class="text-error text-xs mt-1">{{ $message }}</span> @enderror
                    </div>

                    <div class="form-control">
                        <label class="label"><span class="label-text font-medium">Date of Birth <span class="text-error">*</span></span></label>
                        <input wire:model="dob" type="date"
                            class="input input-bordered @error('dob') input-error @enderror"
                            max="{{ now()->format('Y-m-d') }}">
                        @error('dob') <span class="text-error text-xs mt-1">{{ $message }}</span> @enderror
                    </div>

                    <div class="form-control md:col-span-2">
                        <label class="label"><span class="label-text font-medium">Address</span></label>
                        <textarea wire:model="address" class="textarea textarea-bordered" rows="2"
                            placeholder="Full address..."></textarea>
                    </div>
                </div>
            </div>
        </div>

        {{-- Section 2: Medical Information --}}
        <div class="card bg-base-100 shadow-sm">
            <div class="card-body p-6">
                <div class="flex items-center gap-2 mb-5">
                    <div class="w-8 h-8 bg-error/10 rounded-lg flex items-center justify-center">
                        <span class="text-error font-bold text-sm">2</span>
                    </div>
                    <div>
                        <h3 class="font-semibold text-sm uppercase tracking-wider text-base-content/70">Medical Information</h3>
                        <p class="text-xs text-base-content/40">Clinical details for accurate diagnosis and care</p>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div class="form-control">
                        <label class="label"><span class="label-text font-medium">Blood Group</span></label>
                        <select wire:model="blood_group" class="select select-bordered">
                            <option value="">Select blood group</option>
                            @foreach (['A+','A-','B+','B-','AB+','AB-','O+','O-'] as $bg)
                                <option value="{{ $bg }}">{{ $bg }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-control">
                        <label class="label"><span class="label-text font-medium">Height (cm)</span></label>
                        <input wire:model="height" type="number" step="0.1"
                            class="input input-bordered" placeholder="e.g. 170">
                    </div>

                    <div class="form-control">
                        <label class="label"><span class="label-text font-medium">Weight (kg)</span></label>
                        <input wire:model="weight" type="number" step="0.1"
                            class="input input-bordered" placeholder="e.g. 65">
                    </div>
                </div>

                {{-- Allergies Warning --}}
                <div class="form-control mt-4">
                    <label class="label">
                        <span class="label-text font-medium">Known Allergies</span>
                        <span class="label-text-alt text-warning">⚠️ Important</span>
                    </label>
                    <div class="relative">
                        <textarea wire:model="allergies" class="textarea textarea-bordered w-full" rows="2"
                            placeholder="List any known drug allergies, food allergies, or other allergies..."></textarea>
                    </div>
                    <label class="label">
                        <span class="label-text-alt text-base-content/40">Leave blank if no known allergies</span>
                    </label>
                </div>

                <div class="form-control mt-1">
                    <label class="label"><span class="label-text font-medium">Past Medical History</span></label>
                    <textarea wire:model="medical_history" class="textarea textarea-bordered" rows="3"
                        placeholder="Previous illnesses, surgeries, chronic conditions, ongoing medications..."></textarea>
                </div>
            </div>
        </div>

        {{-- Section 3: Emergency Contact --}}
        <div class="card bg-base-100 shadow-sm">
            <div class="card-body p-6">
                <div class="flex items-center gap-2 mb-5">
                    <div class="w-8 h-8 bg-warning/10 rounded-lg flex items-center justify-center">
                        <span class="text-warning font-bold text-sm">3</span>
                    </div>
                    <div>
                        <h3 class="font-semibold text-sm uppercase tracking-wider text-base-content/70">Emergency Contact</h3>
                        <p class="text-xs text-base-content/40">Contact person in case of emergency</p>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="form-control">
                        <label class="label"><span class="label-text font-medium">Contact Person Name</span></label>
                        <input wire:model="emergency_contact_name" type="text"
                            class="input input-bordered"
                            placeholder="Full name of emergency contact">
                    </div>

                    <div class="form-control">
                        <label class="label"><span class="label-text font-medium">Contact Phone Number</span></label>
                        <input wire:model="emergency_contact_phone" type="text"
                            class="input input-bordered"
                            placeholder="+91 99999 99999">
                    </div>
                </div>
            </div>
        </div>

        {{-- Form Actions --}}
        <div class="flex items-center justify-between pb-6">
            <p class="text-xs text-base-content/40">
                <span class="text-error">*</span> Required fields
            </p>
            <div class="flex items-center gap-3">
                <a href="{{ route('patients.index') }}" class="btn btn-ghost">Cancel</a>
                <button wire:click="save"
                    wire:loading.attr="disabled"
                    class="btn btn-primary gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" wire:loading.remove>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                    </svg>
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 animate-spin hidden" wire:loading fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                    </svg>
                    <span wire:loading.remove>Register Patient</span>
                    <span wire:loading>Registering...</span>
                </button>
            </div>
        </div>
    </div>
</div>
