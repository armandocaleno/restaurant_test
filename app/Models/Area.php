<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Area extends Model
{
    protected $fillable = ['name'];

    // Relación: Un área tiene muchas mesas
    public function tables()
    {
        return $this->hasMany(Table::class);
    }
}
