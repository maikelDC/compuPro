<?php

namespace App\Models;

use App\Casts\MoneyCast;
use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    protected $fillable = [
        'equipment_id',
        'description',
        'details',
        'price',
    ];

    protected $casts = [
        'price' => MoneyCast::class,
    ];

    public function equipment()
    {
        return $this->belongsTo(Equipment::class);
    }
}
