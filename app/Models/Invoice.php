<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Invoice extends Model
{
    protected $fillable = [
        'invoice_number',
        'patient_id',
        'appointment_id',
        'subtotal',
        'tax',
        'discount',
        'total',
        'status',
        'paid_amount',
        'due_date',
        'notes',
    ];

    protected $casts = ['due_date' => 'date'];

    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }
    public function appointment()
    {
        return $this->belongsTo(Appointment::class);
    }
    public function items()
    {
        return $this->hasMany(InvoiceItem::class);
    }
}
