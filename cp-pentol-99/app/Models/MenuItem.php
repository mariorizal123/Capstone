<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MenuItem extends Model
{
    protected $table = 'menu_item';
    protected $primaryKey = 'id_Menu_item';
    protected $guarded = [];

    protected $casts = [
        'is_available' => 'boolean',
        'is_featured' => 'boolean',
        'skor_saw' => 'float',
    ];
}

