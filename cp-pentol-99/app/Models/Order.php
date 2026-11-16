<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $table = 'order';
    protected $primaryKey = 'id_order';
    protected $guarded = [];

    public function items()
    {
        return $this->hasMany(OrderItem::class, 'order_id_order', 'id_order');
    }

    public function payment()
    {
        return $this->belongsTo(Payment::class, 'Payment_id_Payment', 'id_Payment');
    }

    public function histories()
    {
        return $this->hasMany(OrderHistory::class, 'order_id', 'id_order');
    }
}

