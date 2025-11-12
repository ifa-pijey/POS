<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Adjustment extends Model
{
    use HasFactory;

    protected $fillable = [
        'adjustment_number',
        'adjustment_date',
        'description',
        'total',
        'image',
    ];

    // Relasi ke Adjustment Details
    public function details()
    {
        return $this->hasMany(AdjustmentDetail::class);
    }
}
