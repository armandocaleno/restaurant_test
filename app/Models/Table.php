<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Table extends Model
{
     protected $fillable = ['name', 'area_id', 'x_pos', 'y_pos', 'width', 'height', 'status'];

    public function area()
    {
        return $this->belongsTo(Area::class);
    }
}
