<div>
    <div class="flex items-center justify-between mb-6">
        <div>
            <h2 class="text-xl font-bold">Appointments</h2>
            <p class="text-sm text-base-content/50">Manage patient appointments</p>
        </div>
        <a href="{{ route('appointments.create') }}" class="btn btn-primary btn-sm">+ Book Appointment</a>
    </div>

    <!-- Filters -->
    <div class="card bg-base-100 shadow-sm mb-5">
        <div class="card-body p-4">
            <div class="flex flex-wrap gap-3">
                <input wire:model.live.debounce.300ms="search" type="text"
                    placeholder="Search patient / appointment no..."
                    class="input input-bordered input-sm flex-1 min-w-[200px]">
                <select wire:model.live="filterStatus" class="select select-bordered select-sm">
                    <option value="">All Status</option>
                    <option value="pending">Pending</option>
                    <option value="confirmed">Confirmed</option>
                    <option value="completed">Completed</option>
                    <option value="cancelled">Cancelled</option>
                </select>
                <input wire:model.live="filterDate" type="date" class="input input-bordered input-sm">
            </div>
        </div>
    </div>

    <!-- Table -->
    <div class="card bg-base-100 shadow-sm">
        <div class="overflow-x-auto">
            <table class="table">
                <thead>
                    <tr class="bg-base-200 text-xs uppercase text-base-content/60">
                        <th>Appointment #</th>
                        <th>Patient</th>
                        <th>Doctor</th>
                        <th>Department</th>
                        <th>Date & Time</th>
                        <th>Type</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($appointments as $apt)
                    <tr class="hover">
                        <td class="font-mono text-xs text-primary">{{ $apt->appointment_number }}</td>
                        <td>
                            <div class="flex items-center gap-2">
                                <img src="{{ $apt->patient->user->avatar_url }}" class="w-7 h-7 rounded-full" alt="">
                                <span class="text-sm font-medium">{{ $apt->patient->user->name }}</span>
                            </div>
                        </td>
                        <td class="text-sm">Dr. {{ $apt->doctor->user->name }}</td>
                        <td class="text-sm">{{ $apt->department->name }}</td>
                        <td>
                            <div class="text-sm">{{ $apt->appointment_date->format('d M Y') }}</div>
                            <div class="text-xs text-base-content/50">{{ \Carbon\Carbon::parse($apt->appointment_time)->format('h:i A') }}</div>
                        </td>
                        <td>
                            <span class="badge badge-ghost badge-sm capitalize">{{ str_replace('_', ' ', $apt->type) }}</span>
                        </td>
                        <td>
                            <span class="badge badge-sm {{ $apt->status_badge }} capitalize">{{ $apt->status }}</span>
                        </td>
                        <td>
                            <div class="dropdown dropdown-end">
                                <button tabindex="0" class="btn btn-ghost btn-xs">•••</button>
                                <ul tabindex="0" class="dropdown-content menu p-2 shadow bg-base-100 rounded-box w-48 z-50">
                                    <li><a href="{{ route('appointments.show', $apt) }}">View Details</a></li>
                                    @if ($apt->status === 'pending')
                                    <li><button wire:click="updateStatus({{ $apt->id }}, 'confirmed')">Confirm</button></li>
                                    @endif
                                    @if ($apt->status === 'confirmed' && !$apt->medicalRecord)
                                    <li><a href="{{ route('medical-records.create', $apt) }}">Add Medical Record</a></li>
                                    @endif
                                    @if ($apt->status === 'completed' && !$apt->invoice)
                                    <li><a href="{{ route('invoices.create', $apt) }}">Create Invoice</a></li>
                                    @endif
                                    @if (in_array($apt->status, ['pending', 'confirmed']))
                                    <li><button wire:click="updateStatus({{ $apt->id }}, 'cancelled')" class="text-error">Cancel</button></li>
                                    @endif
                                </ul>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center py-10 text-base-content/50">No appointments found</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-4">{{ $appointments->links() }}</div>
    </div>
</div>
