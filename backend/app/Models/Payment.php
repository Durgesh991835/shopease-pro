<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id', 'transaction_id', 'amount', 'payment_method', 
        'status', 'payment_response'
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'payment_response' => 'array'
    ];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }
}