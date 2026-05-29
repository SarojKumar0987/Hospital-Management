<?php

namespace App\Livewire\Billing;

use App\Models\Invoice;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    public string $search = '';
    public string $filterStatus = '';
    public string $filterMonth = '';

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function render()
    {
        $invoices = Invoice::with(['patient.user', 'appointment'])
            ->when(
                $this->search,
                fn($q) =>
                $q->where('invoice_number', 'like', '%' . $this->search . '%')
                    ->orWhereHas(
                        'patient.user',
                        fn($u) =>
                        $u->where('name', 'like', '%' . $this->search . '%')
                    )
            )
            ->when($this->filterStatus, fn($q) => $q->where('status', $this->filterStatus))
            ->when(
                $this->filterMonth,
                fn($q) =>
                $q->whereMonth('created_at', date('m', strtotime($this->filterMonth)))
                    ->whereYear('created_at', date('Y', strtotime($this->filterMonth)))
            )
            ->latest()->paginate(10);

        $summary = [
            'total' => Invoice::sum('total'),
            'paid' => Invoice::where('status', 'paid')->sum('total'),
            'unpaid' => Invoice::where('status', 'unpaid')->sum('total'),
            'partial' => Invoice::where('status', 'partial')->sum('total'),
        ];

        return view('livewire.billing.index', compact('invoices', 'summary'))
            ->layout('layouts.app');
    }
}
