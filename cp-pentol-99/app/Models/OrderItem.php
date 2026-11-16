<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    protected $table = 'order_item';
    protected $primaryKey = 'id_Order_item';
    protected $guarded = [];

    public function menuItem()
    {
        return $this->belongsTo(MenuItem::class, 'Menu_item_id_Menu_item', 'id_Menu_item');
    }

    public function menu()
    {
        return $this->belongsTo(MenuItem::class, 'Menu_item_id_Menu_item', 'id_Menu_item');
    }
}

