<div>
    {{-- Header --}}
    <div class="flex items-center justify-between mb-6">
        <div>
            <h2 class="text-xl font-bold">Patients</h2>
            <p class="text-sm text-base-content/50">Manage all registered patients</p>
        </div>
        <a href="{{ route('patients.create') }}" class="btn btn-primary btn-sm gap-2">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            Register Patient
        </a>
    </div>

    {{-- Filters --}}
    <div class="card bg-base-100 shadow-sm mb-5">
        <div class="card-body p-4">
            <div class="flex flex-wrap gap-3">
                <div class="relative flex-1 min-w-[200px]">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 absolute left-3 top-1/2 -translate-y-1/2 text-base-content/40" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35M17 11A6 6 0 1 1 5 11a6 6 0 0 1 12 0z"/>
                    </svg>
                    <input wire:model.live.debounce.300ms="search"
                        type="text"
                        placeholder="Search by name or patient ID..."
                        class="input input-bordered input-sm pl-9 w-full">
                </div>
                <select wire:model.live="filterBloodGroup" class="select select-bordered select-sm">
                    <option value="">All Blood Groups</option>
                    @foreach (['A+','A-','B+','B-','AB+','AB-','O+','O-'] as $bg)
                        <option value="{{ $bg }}">{{ $bg }}</option>
                    @endforeach
                </select>
            </div>
        </div>
    </div>

    {{-- Patients Table --}}
    <div class="card bg-base-100 shadow-sm">
        <div class="overflow-x-auto">
            <table class="table">
                <thead>
                    <tr class="bg-base-200 text-xs uppercase text-base-content/60">
                        <th>Patient</th>
                        <th>Patient ID</th>
                        <th>Contact</th>
                        <th>Blood Group</th>
                        <th>Age / Gender</th>
                        <th>Registered</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($patients as $patient)
                    <tr class="hover">
                        {{-- Patient Avatar + Name --}}
                        <td>
                            <div class="flex items-center gap-3">
                                <img src="{{ $patient->user->avatar_url }}"
                                    class="w-9 h-9 rounded-full object-cover ring-2 ring-base-200" alt="">
                                <div>
                                    <p class="font-semibold text-sm">{{ $patient->user->name }}</p>
                                    <p class="text-xs text-base-content/50 truncate max-w-[150px]">{{ $patient->user->email }}</p>
                                </div>
                            </div>
                        </td>

                        {{-- Patient ID --}}
                        <td>
                            <span class="font-mono text-xs bg-primary/10 text-primary px-2 py-1 rounded-md">
                                {{ $patient->patient_id }}
                            </span>
                        </td>

                        {{-- Contact --}}
                        <td class="text-sm text-base-content/70">{{ $patient->user->phone ?? '—' }}</td>

                        {{-- Blood Group --}}
                        <td>
                            @if ($patient->blood_group)
                                <span class="badge badge-error badge-sm font-bold">{{ $patient->blood_group }}</span>
                            @else
                                <span class="text-base-content/40 text-xs">N/A</span>
                            @endif
                        </td>

                        {{-- Age / Gender --}}
                        <td>
                            <div class="text-sm">
                                {{ $patient->user->dob ? $patient->user->dob->age . ' yrs' : '—' }}
                            </div>
                            <div class="text-xs text-base-content/50 capitalize">
                                {{ $patient->user->gender ?? '—' }}
                            </div>
                        </td>

                        {{-- Registered --}}
                        <td class="text-sm text-base-content/60">
                            {{ $patient->created_at->format('d M Y') }}
                        </td>

                        {{-- Status --}}
                        <td>
                            <span class="badge badge-sm {{ $patient->user->is_active ? 'badge-success' : 'badge-error' }}">
                                {{ $patient->user->is_active ? 'Active' : 'Inactive' }}
                            </span>
                        </td>

                        {{-- Actions --}}
                        <td>
                            <div class="flex items-center gap-1">
                                <a href="{{ route('patients.show', $patient) }}"
                                    class="btn btn-ghost btn-xs tooltip" data-tip="View Profile">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                    </svg>
                                </a>
                                <a href="{{ route('appointments.create') }}"
                                    class="btn btn-ghost btn-xs tooltip" data-tip="Book Appointment">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                    </svg>
                                </a>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8">
                            <div class="text-center py-16">
                                <div class="text-5xl mb-3">🧑‍🤝‍🧑</div>
                                <p class="text-base-content/50 font-medium">No patients found</p>
                                <p class="text-base-content/30 text-sm mt-1">Try adjusting your search filters</p>
                                <a href="{{ route('patients.create') }}" class="btn btn-primary btn-sm mt-4">
                                    Register First Patient
                                </a>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        @if ($patients->hasPages())
        <div class="p-4 border-t border-base-200">
            {{ $patients->links() }}
        </div>
        @endif
    </div>
</div>
