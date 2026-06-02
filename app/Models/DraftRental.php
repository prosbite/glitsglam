<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DraftRental extends Model
{
    use HasFactory;

    protected $table = 'draft_rentals';

    protected $fillable = [
        'receipt_number',
        'customer_id',
        'pickup_date',
        'return_date',
        'rental_items',
        'payments',
        'total_amount',
        'notes',
        'status',
        'rental_status',
    ];

    protected $casts = [
        'rental_items' => 'array',
        'payments' => 'array',
        'pickup_date' => 'date',
        'return_date' => 'date',
        'total_amount' => 'decimal:2',
    ];

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }
}
