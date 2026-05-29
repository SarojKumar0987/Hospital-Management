<?php

namespace App\Livewire\Billing;

use App\Models\Invoice;
use Livewire\Component;

class Show extends Component
{
    public Invoice $invoice;
    public string $paymentAmount = '';
    public bool $showPaymentModal = false;

    public function mount(Invoice $invoice): void
    {
        $this->invoice = $invoice->load(['patient.user', 'appointment.doctor.user', 'items']);
    }

    public function openPaymentModal(): void
    {
        $this->paymentAmount = $this->invoice->total - $this->invoice->paid_amount;
        $this->showPaymentModal = true;
    }

    public function recordPayment(): void
    {
        $this->validate(['paymentAmount' => 'required|numeric|min:0.01']);

        $newPaid = $this->invoice->paid_amount + $this->paymentAmount;

        $status = match (true) {
            $newPaid >= $this->invoice->total => 'paid',
            $newPaid > 0 => 'partial',
            default => 'unpaid',
        };

        $this->invoice->update([
            'paid_amount' => $newPaid,
            'status' => $status,
        ]);

        $this->showPaymentModal = false;
        $this->invoice->refresh();
        session()->flash('success', 'Payment recorded successfully.');
    }

    public function cancelInvoice(): void
    {
        $this->invoice->update(['status' => 'cancelled']);
        $this->invoice->refresh();
        session()->flash('success', 'Invoice cancelled.');
    }

    public function render()
    {
        return view('livewire.billing.show')->layout('layouts.app');
    }
}
