<div class="max-w-3xl mx-auto">
    <div class="flex items-center gap-3 mb-6">
        <a href="{{ route('doctors.index') }}" class="btn btn-ghost btn-sm btn-circle">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
            </svg>
        </a>
        <div>
            <h2 class="text-xl font-bold">Edit Doctor</h2>
            <p class="text-sm text-base-content/50">Dr. {{ $doctor->user->name }}</p>
        </div>
    </div>

    <div class="space-y-5">

        {{-- Personal Information --}}
        <div class="card bg-base-100 shadow-sm">
            <div class="card-body p-6">
                <h3 class="font-semibold mb-4 text-sm uppercase tracking-wider text-base-content/60">Personal Information</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="form-control">
                        <label class="label"><span class="label-text font-medium">Full Name *</span></label>
                        <input wire:model="name" type="text" class="input input-bordered" placeholder="Dr. John Smith">
                        @error('name') <span class="text-error text-xs mt-1">{{ $message }}</span> @enderror
                    </div>
                    <div class="form-control">
                        <label class="label"><span class="label-text font-medium">Email *</span></label>
                        <input wire:model="email" type="email" class="input input-bordered" placeholder="doctor@hospital.com">
                        @error('email') <span class="text-error text-xs mt-1">{{ $message }}</span> @enderror
                    </div>
                    <div class="form-control">
                        <label class="label"><span class="label-text font-medium">Phone *</span></label>
                        <input wire:model="phone" type="text" class="input input-bordered" placeholder="+91 99999 99999">
                        @error('phone') <span class="text-error text-xs mt-1">{{ $message }}</span> @enderror
                    </div>
                    <div class="form-control">
                        <label class="label"><span class="label-text font-medium">Gender *</span></label>
                        <select wire:model="gender" class="select select-bordered">
                            <option value="">Select gender</option>
                            <option value="male">Male</option>
                            <option value="female">Female</option>
                            <option value="other">Other</option>
                        </select>
                        @error('gender') <span class="text-error text-xs mt-1">{{ $message }}</span> @enderror
                    </div>
                    <div class="form-control">
                        <label class="label"><span class="label-text font-medium">Date of Birth</span></label>
                        <input wire:model="dob" type="date" class="input input-bordered">
                    </div>
                    <div class="form-control">
                        <label class="label"><span class="label-text font-medium">Status</span></label>
                        <label class="cursor-pointer flex items-center gap-3 mt-3">
                            <input wire:model="is_active" type="checkbox" class="toggle toggle-primary toggle-sm">
                            <span class="label-text">{{ $is_active ? 'Active' : 'Inactive' }}</span>
                        </label>
                    </div>
                    <div class="form-control md:col-span-2">
                        <label class="label"><span class="label-text font-medium">Address</span></label>
                        <textarea wire:model="address" class="textarea textarea-bordered" rows="2"></textarea>
                    </div>
                </div>
            </div>
        </div>

        {{-- Professional Information --}}
        <div class="card bg-base-100 shadow-sm">
            <div class="card-body p-6">
                <h3 class="font-semibold mb-4 text-sm uppercase tracking-wider text-base-content/60">Professional Information</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="form-control">
                        <label class="label"><span class="label-text font-medium">Department *</span></label>
                        <select wire:model="department_id" class="select select-bordered">
                            <option value="">Select department</option>
                            @foreach ($departments as $dept)
                                <option value="{{ $dept->id }}">{{ $dept->icon }} {{ $dept->name }}</option>
                            @endforeach
                        </select>
                        @error('department_id') <span class="text-error text-xs mt-1">{{ $message }}</span> @enderror
                    </div>
                    <div class="form-control">
                        <label class="label"><span class="label-text font-medium">Specialization *</span></label>
                        <input wire:model="specialization" type="text" class="input input-bordered" placeholder="e.g. Cardiologist">
                        @error('specialization') <span class="text-error text-xs mt-1">{{ $message }}</span> @enderror
                    </div>
                    <div class="form-control">
                        <label class="label"><span class="label-text font-medium">Qualification *</span></label>
                        <input wire:model="qualification" type="text" class="input input-bordered" placeholder="e.g. MBBS, MD">
                        @error('qualification') <span class="text-error text-xs mt-1">{{ $message }}</span> @enderror
                    </div>
                    <div class="form-control">
                        <label class="label"><span class="label-text font-medium">License Number *</span></label>
                        <input wire:model="license_number" type="text" class="input input-bordered" placeholder="MCI-XXXXXX">
                        @error('license_number') <span class="text-error text-xs mt-1">{{ $message }}</span> @enderror
                    </div>
                    <div class="form-control">
                        <label class="label"><span class="label-text font-medium">Experience (Years) *</span></label>
                        <input wire:model="experience_years" type="number" class="input input-bordered" min="0">
                        @error('experience_years') <span class="text-error text-xs mt-1">{{ $message }}</span> @enderror
                    </div>
                    <div class="form-control">
                        <label class="label"><span class="label-text font-medium">Consultation Fee (₹) *</span></label>
                        <input wire:model="consultation_fee" type="number" class="input input-bordered" placeholder="500">
                        @error('consultation_fee') <span class="text-error text-xs mt-1">{{ $message }}</span> @enderror
                    </div>
                    <div class="form-control md:col-span-2">
                        <label class="label"><span class="label-text font-medium">Bio</span></label>
                        <textarea wire:model="bio" class="textarea textarea-bordered" rows="3"
                            placeholder="Brief professional bio..."></textarea>
                    </div>
                </div>
            </div>
        </div>

        {{-- Availability --}}
        <div class="card bg-base-100 shadow-sm">
            <div class="card-body p-6">
                <h3 class="font-semibold mb-4 text-sm uppercase tracking-wider text-base-content/60">Availability</h3>

                <div class="mb-4">
                    <label class="label"><span class="label-text font-medium">Available Days</span></label>
                    <div class="flex flex-wrap gap-2 mt-1">
                        @foreach (['Monday','Tuesday','Wednesday','Thursday','Friday','Saturday','Sunday'] as $day)
                        <label class="cursor-pointer">
                            <input type="checkbox" wire:model="available_days" value="{{ $day }}" class="hidden peer">
                            <span class="badge peer-checked:badge-primary badge-ghost px-4 py-3 cursor-pointer transition-colors">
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

        {{-- Actions --}}
        <div class="flex items-center justify-end gap-3">
            <a href="{{ route('doctors.index') }}" class="btn btn-ghost">Cancel</a>
            <button wire:click="save" class="btn btn-primary">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                </svg>
                Update Doctor
            </button>
        </div>
    </div>
</div>
