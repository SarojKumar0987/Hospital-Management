<?php

namespace App\Livewire\Billing;

use App\Models\{Appointment, Invoice, InvoiceItem};
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class Create extends Component
{
    public Appointment $appointment;
    public array $items = [];
    public float $tax = 0;
    public float $discount = 0;
    public string $notes = '';
    public string $due_date = '';

    public function mount(Appointment $appointment): void
    {
        $this->appointment = $appointment->load(['patient.user', 'doctor.user']);
        $this->items = [
            ['description' => 'Consultation Fee', 'quantity' => 1, 'unit_price' => $appointment->fee, 'total' => $appointment->fee],
        ];
        $this->due_date = now()->addDays(7)->format('Y-m-d');
    }

    public function addItem(): void
    {
        $this->items[] = ['description' => '', 'quantity' => 1, 'unit_price' => 0, 'total' => 0];
    }

    public function removeItem(int $index): void
    {
        unset($this->items[$index]);
        $this->items = array_values($this->items);
    }

    public function updatedItems(): void
    {
        foreach ($this->items as $i => $item) {
            $this->items[$i]['total'] = ($item['quantity'] ?? 1) * ($item['unit_price'] ?? 0);
        }
    }

    public function getSubtotalProperty(): float
    {
        return collect($this->items)->sum('total');
    }

    public function getTotalProperty(): float
    {
        return $this->subtotal + $this->tax - $this->discount;
    }

    public function save(): void
    {
        DB::transaction(function () {
            $invoice = Invoice::create([
                'invoice_number' => 'INV-' . strtoupper(uniqid()),
                'patient_id' => $this->appointment->patient_id,
                'appointment_id' => $this->appointment->id,
                'subtotal' => $this->subtotal,
                'tax' => $this->tax,
                'discount' => $this->discount,
                'total' => $this->total,
                'due_date' => $this->due_date,
                'notes' => $this->notes,
                'status' => 'unpaid',
            ]);

            foreach ($this->items as $item) {
                InvoiceItem::create([
                    'invoice_id' => $invoice->id,
                    'description' => $item['description'],
                    'quantity' => $item['quantity'],
                    'unit_price' => $item['unit_price'],
                    'total' => $item['total'],
                ]);
            }
        });

        session()->flash('success', 'Invoice created successfully.');
        $this->redirect(route('invoices.index'));
    }

    public function render()
    {
        return view('livewire.billing.create')->layout('layouts.app');
    }
}
