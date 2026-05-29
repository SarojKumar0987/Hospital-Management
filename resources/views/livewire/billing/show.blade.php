<div class="max-w-4xl mx-auto">

    {{-- Header --}}
    <div class="flex items-center justify-between mb-6">
        <div>
            <div class="flex items-center gap-3">
                <a href="{{ route('invoices.index') }}" class="btn btn-ghost btn-sm btn-circle">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                    </svg>
                </a>
                <div>
                    <h2 class="text-xl font-bold">Invoice #{{ $invoice->invoice_number }}</h2>
                    <p class="text-sm text-base-content/50">{{ $invoice->created_at->format('d M Y, h:i A') }}</p>
                </div>
            </div>
        </div>
        <div class="flex items-center gap-2">
            @if ($invoice->status !== 'paid' && $invoice->status !== 'cancelled')
                <button wire:click="openPaymentModal" class="btn btn-success btn-sm">💳 Record Payment</button>
            @endif
            @if ($invoice->status === 'unpaid')
                <button wire:click="cancelInvoice" wire:confirm="Cancel this invoice?" class="btn btn-error btn-sm btn-outline">Cancel</button>
            @endif
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        {{-- Invoice Details --}}
        <div class="lg:col-span-2 space-y-5">

            {{-- Patient & Appointment Info --}}
            <div class="card bg-base-100 shadow-sm">
                <div class="card-body p-6">
                    <div class="grid grid-cols-2 gap-6">
                        <div>
                            <p class="text-xs text-base-content/50 uppercase tracking-wider mb-2">Bill To</p>
                            <p class="font-bold text-base-content">{{ $invoice->patient->user->name }}</p>
                            <p class="text-sm text-base-content/60">{{ $invoice->patient->patient_id }}</p>
                            <p class="text-sm text-base-content/60">{{ $invoice->patient->user->phone }}</p>
                            <p class="text-sm text-base-content/60">{{ $invoice->patient->user->email }}</p>
                        </div>
                        <div>
                            <p class="text-xs text-base-content/50 uppercase tracking-wider mb-2">Appointment</p>
                            @if ($invoice->appointment)
                                <p class="font-medium text-sm">{{ $invoice->appointment->appointment_number }}</p>
                                <p class="text-sm text-base-content/60">Dr. {{ $invoice->appointment->doctor->user->name }}</p>
                                <p class="text-sm text-base-content/60">{{ $invoice->appointment->appointment_date->format('d M Y') }}</p>
                            @else
                                <p class="text-sm text-base-content/50">—</p>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            {{-- Line Items --}}
            <div class="card bg-base-100 shadow-sm">
                <div class="card-body p-6">
                    <h3 class="font-semibold mb-4">Invoice Items</h3>
                    <div class="overflow-x-auto">
                        <table class="table table-sm">
                            <thead>
                                <tr class="bg-base-200 text-xs uppercase text-base-content/60">
                                    <th>Description</th>
                                    <th class="text-center">Qty</th>
                                    <th class="text-right">Unit Price</th>
                                    <th class="text-right">Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($invoice->items as $item)
                                <tr>
                                    <td>{{ $item->description }}</td>
                                    <td class="text-center">{{ $item->quantity }}</td>
                                    <td class="text-right">₹{{ number_format($item->unit_price, 2) }}</td>
                                    <td class="text-right font-medium">₹{{ number_format($item->total, 2) }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="divider"></div>

                    <div class="flex justify-end">
                        <div class="w-64 space-y-2 text-sm">
                            <div class="flex justify-between">
                                <span class="text-base-content/60">Subtotal</span>
                                <span>₹{{ number_format($invoice->subtotal, 2) }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-base-content/60">Tax</span>
                                <span>₹{{ number_format($invoice->tax, 2) }}</span>
                            </div>
                            <div class="flex justify-between text-success">
                                <span>Discount</span>
                                <span>-₹{{ number_format($invoice->discount, 2) }}</span>
                            </div>
                            <div class="divider my-1"></div>
                            <div class="flex justify-between font-bold text-lg">
                                <span>Total</span>
                                <span class="text-primary">₹{{ number_format($invoice->total, 2) }}</span>
                            </div>
                            <div class="flex justify-between text-success font-medium">
                                <span>Paid</span>
                                <span>₹{{ number_format($invoice->paid_amount, 2) }}</span>
                            </div>
                            <div class="flex justify-between font-bold text-error">
                                <span>Balance Due</span>
                                <span>₹{{ number_format($invoice->total - $invoice->paid_amount, 2) }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            @if ($invoice->notes)
            <div class="card bg-base-100 shadow-sm">
                <div class="card-body p-5">
                    <p class="text-xs text-base-content/50 uppercase tracking-wider mb-2">Notes</p>
                    <p class="text-sm text-base-content/70">{{ $invoice->notes }}</p>
                </div>
            </div>
            @endif
        </div>

        {{-- Status Panel --}}
        <div class="space-y-4">
            <div class="card bg-base-100 shadow-sm">
                <div class="card-body p-5">
                    <p class="text-xs text-base-content/50 uppercase tracking-wider mb-3">Payment Status</p>
                    <div class="flex items-center gap-2 mb-4">
                        @php
                            $badgeClass = match($invoice->status) {
                                'paid'      => 'badge-success',
                                'partial'   => 'badge-warning',
                                'unpaid'    => 'badge-error',
                                'cancelled' => 'badge-ghost',
                                default     => 'badge-ghost',
                            };
                        @endphp
                        <span class="badge {{ $badgeClass }} capitalize text-sm px-3 py-2">{{ $invoice->status }}</span>
                    </div>

                    <div class="space-y-3 text-sm">
                        <div class="flex justify-between">
                            <span class="text-base-content/60">Invoice No.</span>
                            <span class="font-mono text-xs">{{ $invoice->invoice_number }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-base-content/60">Issue Date</span>
                            <span>{{ $invoice->created_at->format('d M Y') }}</span>
                        </div>
                        @if ($invoice->due_date)
                        <div class="flex justify-between">
                            <span class="text-base-content/60">Due Date</span>
                            <span class="{{ $invoice->due_date->isPast() && $invoice->status !== 'paid' ? 'text-error font-medium' : '' }}">
                                {{ $invoice->due_date->format('d M Y') }}
                            </span>
                        </div>
                        @endif
                        <div class="divider my-1"></div>
                        <div class="flex justify-between font-bold">
                            <span>Total Amount</span>
                            <span class="text-primary">₹{{ number_format($invoice->total, 2) }}</span>
                        </div>
                        <div class="flex justify-between text-success">
                            <span>Paid</span>
                            <span>₹{{ number_format($invoice->paid_amount, 2) }}</span>
                        </div>
                        <div class="flex justify-between text-error font-semibold">
                            <span>Balance</span>
                            <span>₹{{ number_format($invoice->total - $invoice->paid_amount, 2) }}</span>
                        </div>
                    </div>

                    @if ($invoice->total > 0)
                    <div class="mt-4">
                        <div class="flex justify-between text-xs text-base-content/50 mb-1">
                            <span>Payment Progress</span>
                            <span>{{ round(($invoice->paid_amount / $invoice->total) * 100) }}%</span>
                        </div>
                        <progress class="progress progress-success w-full"
                            value="{{ $invoice->paid_amount }}"
                            max="{{ $invoice->total }}">
                        </progress>
                    </div>
                    @endif
                </div>
            </div>

            <a href="{{ route('patients.show', $invoice->patient) }}" class="btn btn-ghost btn-sm w-full">
                View Patient Profile →
            </a>
        </div>
    </div>

    {{-- Payment Modal --}}
    @if ($showPaymentModal)
    <div class="modal modal-open">
        <div class="modal-box max-w-sm">
            <h3 class="font-bold text-lg mb-4">Record Payment</h3>

            <div class="space-y-3 text-sm mb-4">
                <div class="flex justify-between">
                    <span class="text-base-content/60">Invoice Total</span>
                    <span class="font-medium">₹{{ number_format($invoice->total, 2) }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-base-content/60">Already Paid</span>
                    <span class="text-success">₹{{ number_format($invoice->paid_amount, 2) }}</span>
                </div>
                <div class="flex justify-between font-bold">
                    <span>Balance Due</span>
                    <span class="text-error">₹{{ number_format($invoice->total - $invoice->paid_amount, 2) }}</span>
                </div>
            </div>

            <div class="form-control mb-4">
                <label class="label"><span class="label-text font-medium">Payment Amount (₹) *</span></label>
                <input wire:model="paymentAmount" type="number" step="0.01"
                    class="input input-bordered" placeholder="Enter amount">
                @error('paymentAmount') <span class="text-error text-xs mt-1">{{ $message }}</span> @enderror
            </div>

            <div class="modal-action">
                <button wire:click="$set('showPaymentModal', false)" class="btn btn-ghost">Cancel</button>
                <button wire:click="recordPayment" class="btn btn-success">Confirm Payment</button>
            </div>
        </div>
        <div class="modal-backdrop" wire:click="$set('showPaymentModal', false)"></div>
    </div>
    @endif
</div>
