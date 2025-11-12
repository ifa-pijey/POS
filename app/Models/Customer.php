<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'email',
        'phone',
        'customer_category_id',
    ];

    /**
     * Relasi ke tabel CustomerCategory (Many-to-One)
     */
    public function category()
    {
        return $this->belongsTo(CustomerCategory::class, 'customer_category_id');
    }

    /**
     * Relasi ke tabel Orders (One-to-Many)
     */
    public function orders()
    {
        return $this->hasMany(Order::class);
    }
}
