<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Delivery extends Model
{
    protected $table = 'deliveries';

    protected $fillable = [
        'customer_id',
        'fuel_type',
        'quantity_litres',
        'delivery_date',
        'status',
    ];

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }
}