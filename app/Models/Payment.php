<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{// Explicitly define the table name
    protected $table = 'payments';

    // Specify the attributes that can be saved
    protected $fillable = [
        'order_id',
        'amount_paid'
    ];

    /**
     * Relationship: A Payment belongs to one Order.
     */
    public function order()
    {
        return $this->belongsTo(Order::class, 'order_id');
    }
}
