<div>
    <div class="flex items-center justify-between mb-6">
        <div>
            <h2 class="text-xl font-bold">Departments</h2>
            <p class="text-sm text-base-content/50 mt-1">Manage hospital departments</p>
        </div>
        <button wire:click="openCreateModal" class="btn btn-primary btn-sm gap-2">
            + Add Department
        </button>
    </div>

    <!-- Search -->
    <div class="card bg-base-100 shadow-sm mb-5">
        <div class="card-body p-4">
            <input wire:model.live.debounce.300ms="search" type="text"
                placeholder="Search departments..."
                class="input input-bordered input-sm w-full max-w-xs">
        </div>
    </div>

    <!-- Table -->
    <div class="card bg-base-100 shadow-sm">
        <div class="card-body p-0">
            <div class="overflow-x-auto">
                <table class="table">
                    <thead>
                        <tr class="bg-base-200 text-xs text-base-content/60 uppercase">
                            <th>#</th>
                            <th>Department</th>
                            <th>Description</th>
                            <th>Doctors</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($departments as $dept)
                        <tr class="hover">
                            <td class="text-base-content/50 text-sm">{{ $loop->iteration }}</td>
                            <td>
                                <div class="flex items-center gap-3">
                                    <span class="text-2xl">{{ $dept->icon }}</span>
                                    <span class="font-medium">{{ $dept->name }}</span>
                                </div>
                            </td>
                            <td class="text-sm text-base-content/70 max-w-xs truncate">
                                {{ $dept->description ?? '—' }}
                            </td>
                            <td>
                                <span class="badge badge-ghost badge-sm">{{ $dept->doctors_count }} Doctors</span>
                            </td>
                            <td>
                                <span class="badge badge-sm {{ $dept->is_active ? 'badge-success' : 'badge-error' }}">
                                    {{ $dept->is_active ? 'Active' : 'Inactive' }}
                                </span>
                            </td>
                            <td>
                                <div class="flex items-center gap-2">
                                    <button wire:click="openEditModal({{ $dept->id }})"
                                        class="btn btn-ghost btn-xs">Edit</button>
                                    <button wire:click="delete({{ $dept->id }})"
                                        wire:confirm="Delete this department?"
                                        class="btn btn-ghost btn-xs text-error">Delete</button>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center py-8 text-base-content/50">
                                No departments found
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="p-4">
                {{ $departments->links() }}
            </div>
        </div>
    </div>

    <!-- Modal -->
    @if ($showModal)
    <div class="modal modal-open">
        <div class="modal-box">
            <h3 class="font-bold text-lg mb-4">{{ $editMode ? 'Edit' : 'Add' }} Department</h3>

            <div class="form-control mb-4">
                <label class="label"><span class="label-text">Name *</span></label>
                <input wire:model="name" type="text" class="input input-bordered" placeholder="Department name">
                @error('name') <span class="text-error text-xs mt-1">{{ $message }}</span> @enderror
            </div>

            <div class="form-control mb-4">
                <label class="label"><span class="label-text">Icon (emoji)</span></label>
                <input wire:model="icon" type="text" class="input input-bordered" placeholder="🏥">
            </div>

            <div class="form-control mb-4">
                <label class="label"><span class="label-text">Description</span></label>
                <textarea wire:model="description" class="textarea textarea-bordered" rows="3" placeholder="Brief description..."></textarea>
            </div>

            <div class="form-control mb-6">
                <label class="label cursor-pointer justify-start gap-3">
                    <input wire:model="is_active" type="checkbox" class="checkbox checkbox-primary checkbox-sm">
                    <span class="label-text">Active</span>
                </label>
            </div>

            <div class="modal-action">
                <button wire:click="$set('showModal', false)" class="btn btn-ghost">Cancel</button>
                <button wire:click="save" class="btn btn-primary">{{ $editMode ? 'Update' : 'Create' }}</button>
            </div>
        </div>
        <div class="modal-backdrop" wire:click="$set('showModal', false)"></div>
    </div>
    @endif
</div>
