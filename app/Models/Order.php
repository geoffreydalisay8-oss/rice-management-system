<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
protected $table = 'orders';
    public function rice() {
        return $this->belongsTo(Rice::class, 'rice_id');
    }
}