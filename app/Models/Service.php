<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    protected $fillable = [
        'equipment_id',
        'description',
        'status',
        'cost',
    ];

    public function equipment()
    {
        return $this->belongsTo(Equipment::class);
    }
}
