<div>
    <div class="flex items-center justify-between mb-6">
        <div>
            <h2 class="text-xl font-bold">Doctors</h2>
            <p class="text-sm text-base-content/50">Manage hospital staff</p>
        </div>
        <a href="{{ route('doctors.create') }}" class="btn btn-primary btn-sm">+ Add Doctor</a>
    </div>

    <!-- Filters -->
    <div class="card bg-base-100 shadow-sm mb-5">
        <div class="card-body p-4">
            <div class="flex flex-wrap gap-3">
                <input wire:model.live.debounce.300ms="search" type="text"
                    placeholder="Search by name..."
                    class="input input-bordered input-sm flex-1 min-w-[200px]">
                <select wire:model.live="filterDepartment" class="select select-bordered select-sm">
                    <option value="">All Departments</option>
                    @foreach ($departments as $dept)
                        <option value="{{ $dept->id }}">{{ $dept->name }}</option>
                    @endforeach
                </select>
                <select wire:model.live="filterStatus" class="select select-bordered select-sm">
                    <option value="">All Status</option>
                    <option value="1">Active</option>
                    <option value="0">Inactive</option>
                </select>
            </div>
        </div>
    </div>

    <!-- Doctors Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-4">
        @forelse ($doctors as $doctor)
        <div class="card bg-base-100 shadow-sm hover:shadow-md transition-shadow">
            <div class="card-body p-5">
                <div class="flex items-start gap-4">
                    <img src="{{ $doctor->user->avatar_url }}" class="w-14 h-14 rounded-full object-cover" alt="">
                    <div class="flex-1 min-w-0">
                        <div class="flex items-start justify-between">
                            <div>
                                <h3 class="font-semibold text-base-content">Dr. {{ $doctor->user->name }}</h3>
                                <p class="text-xs text-primary font-medium">{{ $doctor->specialization }}</p>
                            </div>
                            <span class="badge badge-sm {{ $doctor->is_active ? 'badge-success' : 'badge-error' }}">
                                {{ $doctor->is_active ? 'Active' : 'Off' }}
                            </span>
                        </div>
                        <div class="mt-2 space-y-1">
                            <p class="text-xs text-base-content/60">🏥 {{ $doctor->department->name }}</p>
                            <p class="text-xs text-base-content/60">📞 {{ $doctor->user->phone }}</p>
                            <p class="text-xs text-base-content/60">💼 {{ $doctor->experience_years }} years exp.</p>
                            <p class="text-xs font-medium text-success">Consultation: ₹{{ number_format($doctor->consultation_fee) }}</p>
                        </div>
                    </div>
                </div>
                <div class="divider my-2"></div>
                <div class="flex items-center justify-between">
                    <div class="text-xs text-base-content/50">{{ $doctor->qualification }}</div>
                    <div class="flex gap-2">
                        <button wire:click="toggleStatus({{ $doctor->id }})" class="btn btn-ghost btn-xs">
                            {{ $doctor->is_active ? 'Deactivate' : 'Activate' }}
                        </button>
                        <a href="{{ route('doctors.edit', $doctor) }}" class="btn btn-primary btn-xs">Edit</a>
                    </div>
                </div>
            </div>
        </div>
        @empty
        <div class="col-span-3 card bg-base-100 shadow-sm">
            <div class="card-body text-center py-16">
                <p class="text-base-content/50">No doctors found</p>
                <a href="{{ route('doctors.create') }}" class="btn btn-primary btn-sm mx-auto mt-3">Add First Doctor</a>
            </div>
        </div>
        @endforelse
    </div>

    <div class="mt-4">{{ $doctors->links() }}</div>
</div>
