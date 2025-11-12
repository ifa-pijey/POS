<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Purchase extends Model
{
    use HasFactory;

    protected $fillable = [
        'purchase_date',
        'purchase_number',
        'supplier_id',
        'cash_id',
        'total_cost',
        'status',
        'image',
        'description',
        'type_payment',
    ];

    // Relasi ke Supplier (Many-to-One)
    public function supplier()
    {
        return $this->belongsTo(Supplier::class);
    }

    // Relasi ke Cash (Many-to-One)
    public function cash()
    {
        return $this->belongsTo(Cash::class);
    }

    // Relasi ke PurchaseItem (One-to-Many)
    public function items()
    {
        return $this->hasMany(PurchaseItem::class);
    }
}
