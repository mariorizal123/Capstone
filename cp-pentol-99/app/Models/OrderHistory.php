<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderHistory extends Model
{
    protected $table = 'order_history';
    protected $primaryKey = 'id_Order_history';
    protected $guarded = [];
}

