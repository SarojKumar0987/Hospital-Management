<div>
    {{-- Header --}}
    <div class="flex items-center justify-between mb-6">
        <div>
            <h2 class="text-xl font-bold">Billing & Invoices</h2>
            <p class="text-sm text-base-content/50">Manage patient billing and payments</p>
        </div>
    </div>

    {{-- Summary Cards --}}
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
        <div class="card bg-base-100 shadow-sm">
            <div class="card-body p-4">
                <p class="text-xs text-base-content/50 uppercase tracking-wider">Total Billed</p>
                <p class="text-2xl font-bold text-primary mt-1">₹{{ number_format($summary['total']) }}</p>
            </div>
        </div>
        <div class="card bg-base-100 shadow-sm">
            <div class="card-body p-4">
                <p class="text-xs text-base-content/50 uppercase tracking-wider">Collected</p>
                <p class="text-2xl font-bold text-success mt-1">₹{{ number_format($summary['paid']) }}</p>
            </div>
        </div>
        <div class="card bg-base-100 shadow-sm">
            <div class="card-body p-4">
                <p class="text-xs text-base-content/50 uppercase tracking-wider">Pending</p>
                <p class="text-2xl font-bold text-error mt-1">₹{{ number_format($summary['unpaid']) }}</p>
            </div>
        </div>
        <div class="card bg-base-100 shadow-sm">
            <div class="card-body p-4">
                <p class="text-xs text-base-content/50 uppercase tracking-wider">Partial</p>
                <p class="text-2xl font-bold text-warning mt-1">₹{{ number_format($summary['partial']) }}</p>
            </div>
        </div>
    </div>

    {{-- Filters --}}
    <div class="card bg-base-100 shadow-sm mb-5">
        <div class="card-body p-4">
            <div class="flex flex-wrap gap-3">
                <input wire:model.live.debounce.300ms="search" type="text"
                    placeholder="Search invoice no. or patient..."
                    class="input input-bordered input-sm flex-1 min-w-[200px]">
                <select wire:model.live="filterStatus" class="select select-bordered select-sm">
                    <option value="">All Status</option>
                    <option value="unpaid">Unpaid</option>
                    <option value="partial">Partial</option>
                    <option value="paid">Paid</option>
                    <option value="cancelled">Cancelled</option>
                </select>
                <input wire:model.live="filterMonth" type="month" class="input input-bordered input-sm">
            </div>
        </div>
    </div>

    {{-- Invoices Table --}}
    <div class="card bg-base-100 shadow-sm">
        <div class="overflow-x-auto">
            <table class="table">
                <thead>
                    <tr class="bg-base-200 text-xs uppercase text-base-content/60">
                        <th>Invoice #</th>
                        <th>Patient</th>
                        <th>Appointment</th>
                        <th>Total</th>
                        <th>Paid</th>
                        <th>Balance</th>
                        <th>Due Date</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($invoices as $invoice)
                    @php
                        $badgeClass = match($invoice->status) {
                            'paid'      => 'badge-success',
                            'partial'   => 'badge-warning',
                            'unpaid'    => 'badge-error',
                            'cancelled' => 'badge-ghost',
                            default     => 'badge-ghost',
                        };
                    @endphp
                    <tr class="hover">
                        <td class="font-mono text-xs text-primary">{{ $invoice->invoice_number }}</td>
                        <td>
                            <div class="flex items-center gap-2">
                                <img src="{{ $invoice->patient->user->avatar_url }}" class="w-7 h-7 rounded-full" alt="">
                                <div>
                                    <p class="text-sm font-medium">{{ $invoice->patient->user->name }}</p>
                                    <p class="text-xs text-base-content/50">{{ $invoice->patient->patient_id }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="text-xs font-mono text-base-content/60">
                            {{ $invoice->appointment?->appointment_number ?? '—' }}
                        </td>
                        <td class="font-semibold">₹{{ number_format($invoice->total, 2) }}</td>
                        <td class="text-success">₹{{ number_format($invoice->paid_amount, 2) }}</td>
                        <td class="{{ $invoice->total - $invoice->paid_amount > 0 ? 'text-error font-medium' : 'text-base-content/50' }}">
                            ₹{{ number_format($invoice->total - $invoice->paid_amount, 2) }}
                        </td>
                        <td class="text-sm {{ $invoice->due_date?->isPast() && $invoice->status !== 'paid' ? 'text-error font-medium' : '' }}">
                            {{ $invoice->due_date?->format('d M Y') ?? '—' }}
                        </td>
                        <td>
                            <span class="badge badge-sm {{ $badgeClass }} capitalize">{{ $invoice->status }}</span>
                        </td>
                        <td>
                            <a href="{{ route('invoices.show', $invoice) }}" class="btn btn-ghost btn-xs">View</a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="9" class="text-center py-10 text-base-content/50">No invoices found</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-4">{{ $invoices->links() }}</div>
    </div>
</div>
