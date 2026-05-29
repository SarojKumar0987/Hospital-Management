<div class="max-w-4xl mx-auto">
    <div class="mb-6">
        <h2 class="text-xl font-bold">Create Invoice</h2>
        <p class="text-sm text-base-content/50">Appointment: {{ $appointment->appointment_number }}</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Invoice Form -->
        <div class="lg:col-span-2 card bg-base-100 shadow-sm">
            <div class="card-body p-6">
                <!-- Patient Info -->
                <div class="bg-base-200 rounded-xl p-4 mb-5">
                    <div class="grid grid-cols-2 gap-4 text-sm">
                        <div>
                            <p class="text-base-content/50 text-xs mb-1">PATIENT</p>
                            <p class="font-semibold">{{ $appointment->patient->user->name }}</p>
                            <p class="text-xs text-base-content/50">{{ $appointment->patient->patient_id }}</p>
                        </div>
                        <div>
                            <p class="text-base-content/50 text-xs mb-1">DOCTOR</p>
                            <p class="font-semibold">Dr. {{ $appointment->doctor->user->name }}</p>
                            <p class="text-xs text-base-content/50">{{ $appointment->appointment_date->format('d M Y') }}</p>
                        </div>
                    </div>
                </div>

                <!-- Line Items -->
                <div class="mb-4">
                    <div class="flex items-center justify-between mb-3">
                        <h3 class="font-semibold text-sm">Invoice Items</h3>
                        <button wire:click="addItem" class="btn btn-ghost btn-xs">+ Add Item</button>
                    </div>
                    <div class="space-y-3">
                        @foreach ($items as $i => $item)
                        <div class="grid grid-cols-12 gap-2 items-start">
                            <div class="col-span-5">
                                <input wire:model.live="items.{{ $i }}.description" type="text"
                                    class="input input-bordered input-sm w-full" placeholder="Description">
                            </div>
                            <div class="col-span-2">
                                <input wire:model.live="items.{{ $i }}.quantity" type="number"
                                    class="input input-bordered input-sm w-full" placeholder="Qty" min="1">
                            </div>
                            <div class="col-span-2">
                                <input wire:model.live="items.{{ $i }}.unit_price" type="number"
                                    class="input input-bordered input-sm w-full" placeholder="Price">
                            </div>
                            <div class="col-span-2">
                                <input type="number" value="{{ $item['total'] }}" class="input input-bordered input-sm w-full bg-base-200" readonly>
                            </div>
                            <div class="col-span-1 flex justify-center pt-1">
                                @if (count($items) > 1)
                                <button wire:click="removeItem({{ $i }})" class="btn btn-ghost btn-xs text-error">✕</button>
                                @endif
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>

                <!-- Tax / Discount / Notes -->
                <div class="grid grid-cols-2 gap-4">
                    <div class="form-control">
                        <label class="label"><span class="label-text text-xs">Tax (₹)</span></label>
                        <input wire:model.live="tax" type="number" class="input input-bordered input-sm" placeholder="0">
                    </div>
                    <div class="form-control">
                        <label class="label"><span class="label-text text-xs">Discount (₹)</span></label>
                        <input wire:model.live="discount" type="number" class="input input-bordered input-sm" placeholder="0">
                    </div>
                </div>

                <div class="form-control mt-3">
                    <label class="label"><span class="label-text text-xs">Notes</span></label>
                    <textarea wire:model="notes" class="textarea textarea-bordered textarea-sm" rows="2"></textarea>
                </div>
            </div>
        </div>

        <!-- Summary -->
        <div class="space-y-4">
            <div class="card bg-base-100 shadow-sm">
                <div class="card-body p-5">
                    <h3 class="font-semibold mb-4">Summary</h3>
                    <div class="space-y-2 text-sm">
                        <div class="flex justify-between">
                            <span class="text-base-content/60">Subtotal</span>
                            <span>₹{{ number_format($this->subtotal, 2) }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-base-content/60">Tax</span>
                            <span>₹{{ number_format($tax, 2) }}</span>
                        </div>
                        <div class="flex justify-between text-success">
                            <span>Discount</span>
                            <span>-₹{{ number_format($discount, 2) }}</span>
                        </div>
                        <div class="divider my-2"></div>
                        <div class="flex justify-between font-bold text-lg">
                            <span>Total</span>
                            <span class="text-primary">₹{{ number_format($this->total, 2) }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="form-control">
                <label class="label"><span class="label-text font-medium text-sm">Due Date</span></label>
                <input wire:model="due_date" type="date" class="input input-bordered input-sm">
            </div>

            <button wire:click="save" class="btn btn-primary w-full">Generate Invoice</button>
            <a href="{{ route('invoices.index') }}" class="btn btn-ghost w-full btn-sm">Cancel</a>
        </div>
    </div>
</div>
