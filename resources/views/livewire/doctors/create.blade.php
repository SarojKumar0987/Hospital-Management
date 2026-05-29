<div class="max-w-3xl mx-auto">
    <div class="flex items-center gap-3 mb-6">
        <a href="{{ route('doctors.index') }}" class="btn btn-ghost btn-sm btn-circle">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
            </svg>
        </a>
        <div>
            <h2 class="text-xl font-bold">Add New Doctor</h2>
            <p class="text-sm text-base-content/50">Register a new doctor to the system</p>
        </div>
    </div>

    <div class="space-y-5">

        {{-- Personal Information --}}
        <div class="card bg-base-100 shadow-sm">
            <div class="card-body p-6">
                <div class="flex items-center gap-2 mb-5">
                    <div class="w-8 h-8 bg-primary/10 rounded-lg flex items-center justify-center">
                        <span class="text-primary font-bold text-sm">1</span>
                    </div>
                    <h3 class="font-semibold text-sm uppercase tracking-wider text-base-content/70">Personal Information</h3>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="form-control">
                        <label class="label"><span class="label-text font-medium">Full Name <span class="text-error">*</span></span></label>
                        <input wire:model="name" type="text"
                            class="input input-bordered @error('name') input-error @enderror"
                            placeholder="Dr. John Smith">
                        @error('name') <span class="text-error text-xs mt-1">{{ $message }}</span> @enderror
                    </div>

                    <div class="form-control">
                        <label class="label"><span class="label-text font-medium">Email Address <span class="text-error">*</span></span></label>
                        <input wire:model="email" type="email"
                            class="input input-bordered @error('email') input-error @enderror"
                            placeholder="doctor@hospital.com">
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
                        <label class="label"><span class="label-text font-medium">Date of Birth</span></label>
                        <input wire:model="dob" type="date"
                            class="input input-bordered"
                            max="{{ now()->subYears(18)->format('Y-m-d') }}">
                    </div>

                    <div class="form-control md:col-span-2">
                        <label class="label"><span class="label-text font-medium">Address</span></label>
                        <textarea wire:model="address" class="textarea textarea-bordered" rows="2"
                            placeholder="Full residential address..."></textarea>
                    </div>
                </div>
            </div>
        </div>

        {{-- Professional Information --}}
        <div class="card bg-base-100 shadow-sm">
            <div class="card-body p-6">
                <div class="flex items-center gap-2 mb-5">
                    <div class="w-8 h-8 bg-secondary/10 rounded-lg flex items-center justify-center">
                        <span class="text-secondary font-bold text-sm">2</span>
                    </div>
                    <h3 class="font-semibold text-sm uppercase tracking-wider text-base-content/70">Professional Information</h3>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="form-control">
                        <label class="label"><span class="label-text font-medium">Department <span class="text-error">*</span></span></label>
                        <select wire:model="department_id" class="select select-bordered @error('department_id') select-error @enderror">
                            <option value="">Select department</option>
                            @foreach ($departments as $dept)
                                <option value="{{ $dept->id }}">{{ $dept->icon }} {{ $dept->name }}</option>
                            @endforeach
                        </select>
                        @error('department_id') <span class="text-error text-xs mt-1">{{ $message }}</span> @enderror
                    </div>

                    <div class="form-control">
                        <label class="label"><span class="label-text font-medium">Specialization <span class="text-error">*</span></span></label>
                        <input wire:model="specialization" type="text"
                            class="input input-bordered @error('specialization') input-error @enderror"
                            placeholder="e.g. Cardiologist, Neurologist">
                        @error('specialization') <span class="text-error text-xs mt-1">{{ $message }}</span> @enderror
                    </div>

                    <div class="form-control">
                        <label class="label"><span class="label-text font-medium">Qualification <span class="text-error">*</span></span></label>
                        <input wire:model="qualification" type="text"
                            class="input input-bordered @error('qualification') input-error @enderror"
                            placeholder="e.g. MBBS, MD, DM">
                        @error('qualification') <span class="text-error text-xs mt-1">{{ $message }}</span> @enderror
                    </div>

                    <div class="form-control">
                        <label class="label"><span class="label-text font-medium">License Number <span class="text-error">*</span></span></label>
                        <input wire:model="license_number" type="text"
                            class="input input-bordered @error('license_number') input-error @enderror"
                            placeholder="MCI-XXXXXX">
                        @error('license_number') <span class="text-error text-xs mt-1">{{ $message }}</span> @enderror
                    </div>

                    <div class="form-control">
                        <label class="label"><span class="label-text font-medium">Experience (Years) <span class="text-error">*</span></span></label>
                        <input wire:model="experience_years" type="number"
                            class="input input-bordered @error('experience_years') input-error @enderror"
                            placeholder="0" min="0" max="60">
                        @error('experience_years') <span class="text-error text-xs mt-1">{{ $message }}</span> @enderror
                    </div>

                    <div class="form-control">
                        <label class="label"><span class="label-text font-medium">Consultation Fee (₹) <span class="text-error">*</span></span></label>
                        <div class="input-group">
                            <span class="bg-base-200 px-3 flex items-center rounded-l-lg border border-r-0 border-base-300 text-sm font-medium">₹</span>
                            <input wire:model="consultation_fee" type="number"
                                class="input input-bordered w-full rounded-l-none @error('consultation_fee') input-error @enderror"
                                placeholder="500" min="0">
                        </div>
                        @error('consultation_fee') <span class="text-error text-xs mt-1">{{ $message }}</span> @enderror
                    </div>

                    <div class="form-control md:col-span-2">
                        <label class="label"><span class="label-text font-medium">Professional Bio</span></label>
                        <textarea wire:model="bio" class="textarea textarea-bordered" rows="3"
                            placeholder="Brief professional biography, achievements, areas of expertise..."></textarea>
                    </div>
                </div>
            </div>
        </div>

        {{-- Availability Schedule --}}
        <div class="card bg-base-100 shadow-sm">
            <div class="card-body p-6">
                <div class="flex items-center gap-2 mb-5">
                    <div class="w-8 h-8 bg-accent/10 rounded-lg flex items-center justify-center">
                        <span class="text-accent font-bold text-sm">3</span>
                    </div>
                    <h3 class="font-semibold text-sm uppercase tracking-wider text-base-content/70">Availability Schedule</h3>
                </div>

                <div class="mb-5">
                    <label class="label mb-1"><span class="label-text font-medium">Available Days</span></label>
                    <div class="flex flex-wrap gap-2">
                        @foreach (['Monday','Tuesday','Wednesday','Thursday','Friday','Saturday','Sunday'] as $day)
                        <label class="cursor-pointer select-none">
                            <input type="checkbox" wire:model="available_days" value="{{ $day }}" class="hidden peer">
                            <span class="inline-flex items-center px-4 py-2 rounded-lg text-sm font-medium border border-base-300
                                         peer-checked:bg-primary peer-checked:text-white peer-checked:border-primary
                                         hover:bg-base-200 transition-all duration-150">
                                {{ substr($day, 0, 3) }}
                            </span>
                        </label>
                        @endforeach
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div class="form-control">
                        <label class="label"><span class="label-text font-medium">Available From</span></label>
                        <input wire:model="available_from" type="time" class="input input-bordered">
                    </div>
                    <div class="form-control">
                        <label class="label"><span class="label-text font-medium">Available To</span></label>
                        <input wire:model="available_to" type="time" class="input input-bordered">
                    </div>
                </div>
            </div>
        </div>

        {{-- Form Actions --}}
        <div class="flex items-center justify-end gap-3 pb-6">
            <a href="{{ route('doctors.index') }}" class="btn btn-ghost">Cancel</a>
            <button wire:click="save"
                wire:loading.attr="disabled"
                wire:loading.class="loading"
                class="btn btn-primary gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                </svg>
                <span wire:loading.remove>Register Doctor</span>
                <span wire:loading>Saving...</span>
            </button>
        </div>
    </div>
</div>
