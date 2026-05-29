<div>
    {{-- Header --}}
    <div class="flex items-center justify-between mb-6">
        <div>
            <h2 class="text-xl font-bold">Medical Records</h2>
            <p class="text-sm text-base-content/50">Patient diagnosis and treatment records</p>
        </div>
    </div>

    {{-- Search --}}
    <div class="card bg-base-100 shadow-sm mb-5">
        <div class="card-body p-4">
            <input wire:model.live.debounce.300ms="search" type="text"
                placeholder="Search by patient name or diagnosis..."
                class="input input-bordered input-sm w-full max-w-md">
        </div>
    </div>

    {{-- Records Table --}}
    <div class="card bg-base-100 shadow-sm">
        <div class="overflow-x-auto">
            <table class="table">
                <thead>
                    <tr class="bg-base-200 text-xs uppercase text-base-content/60">
                        <th>#</th>
                        <th>Patient</th>
                        <th>Doctor</th>
                        <th>Appointment Date</th>
                        <th>Diagnosis</th>
                        <th>Follow-Up</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($records as $record)
                    <tr class="hover">
                        <td class="text-base-content/50 text-sm">{{ $loop->iteration }}</td>
                        <td>
                            <div class="flex items-center gap-2">
                                <img src="{{ $record->patient->user->avatar_url }}" class="w-7 h-7 rounded-full" alt="">
                                <div>
                                    <p class="text-sm font-medium">{{ $record->patient->user->name }}</p>
                                    <p class="text-xs text-base-content/50">{{ $record->patient->patient_id }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="text-sm">Dr. {{ $record->doctor->user->name }}</td>
                        <td class="text-sm">{{ $record->appointment->appointment_date->format('d M Y') }}</td>
                        <td>
                            <p class="text-sm max-w-xs truncate">{{ $record->diagnosis }}</p>
                        </td>
                        <td>
                            @if ($record->follow_up_date)
                                <span class="badge badge-sm {{ $record->follow_up_date->isPast() ? 'badge-error' : 'badge-info' }}">
                                    {{ $record->follow_up_date->format('d M Y') }}
                                </span>
                            @else
                                <span class="text-base-content/40 text-xs">None</span>
                            @endif
                        </td>
                        <td>
                            <button wire:click="viewRecord({{ $record->id }})"
                                class="btn btn-ghost btn-xs">View</button>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center py-10 text-base-content/50">No medical records found</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-4">{{ $records->links() }}</div>
    </div>

    {{-- Record Detail Modal --}}
    @if ($viewingRecord)
    <div class="modal modal-open">
        <div class="modal-box max-w-2xl">
            <div class="flex items-center justify-between mb-5">
                <h3 class="font-bold text-lg">Medical Record Details</h3>
                <button wire:click="closeModal" class="btn btn-ghost btn-sm btn-circle">✕</button>
            </div>

            {{-- Patient & Doctor Info --}}
            <div class="grid grid-cols-2 gap-4 bg-base-200 rounded-xl p-4 mb-5">
                <div>
                    <p class="text-xs text-base-content/50 mb-1">PATIENT</p>
                    <p class="font-semibold">{{ $viewingRecord->patient->user->name }}</p>
                    <p class="text-xs text-base-content/50">{{ $viewingRecord->patient->patient_id }}</p>
                </div>
                <div>
                    <p class="text-xs text-base-content/50 mb-1">ATTENDING DOCTOR</p>
                    <p class="font-semibold">Dr. {{ $viewingRecord->doctor->user->name }}</p>
                    <p class="text-xs text-base-content/50">
                        {{ $viewingRecord->appointment->appointment_date->format('d M Y') }}
                    </p>
                </div>
            </div>

            <div class="space-y-4">
                <div>
                    <p class="text-xs text-base-content/50 uppercase tracking-wider mb-1">Diagnosis</p>
                    <div class="bg-base-200 rounded-lg p-3 text-sm">{{ $viewingRecord->diagnosis }}</div>
                </div>

                @if ($viewingRecord->prescription)
                <div>
                    <p class="text-xs text-base-content/50 uppercase tracking-wider mb-1">Prescription</p>
                    <div class="bg-base-200 rounded-lg p-3 text-sm whitespace-pre-line">{{ $viewingRecord->prescription }}</div>
                </div>
                @endif

                @if ($viewingRecord->treatment)
                <div>
                    <p class="text-xs text-base-content/50 uppercase tracking-wider mb-1">Treatment Plan</p>
                    <div class="bg-base-200 rounded-lg p-3 text-sm">{{ $viewingRecord->treatment }}</div>
                </div>
                @endif

                @if ($viewingRecord->lab_tests)
                <div>
                    <p class="text-xs text-base-content/50 uppercase tracking-wider mb-1">Lab Tests</p>
                    <div class="bg-base-200 rounded-lg p-3 text-sm">{{ $viewingRecord->lab_tests }}</div>
                </div>
                @endif

                @if ($viewingRecord->follow_up_date)
                <div class="flex items-center gap-2">
                    <span class="text-xs text-base-content/50 uppercase tracking-wider">Follow-Up Date:</span>
                    <span class="badge badge-info">{{ $viewingRecord->follow_up_date->format('d M Y') }}</span>
                </div>
                @endif

                @if ($viewingRecord->notes)
                <div>
                    <p class="text-xs text-base-content/50 uppercase tracking-wider mb-1">Notes</p>
                    <div class="bg-base-200 rounded-lg p-3 text-sm">{{ $viewingRecord->notes }}</div>
                </div>
                @endif
            </div>

            <div class="modal-action">
                <button wire:click="closeModal" class="btn btn-ghost">Close</button>
            </div>
        </div>
        <div class="modal-backdrop" wire:click="closeModal"></div>
    </div>
    @endif
</div>
