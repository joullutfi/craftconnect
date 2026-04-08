<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Review extends Model
{
    use HasFactory;

    /**
     * Velden die ingevuld mogen worden.
     */
    protected $fillable = [
        'order_id',
        'product_id',
        'user_id',
        'rating',
        'comment',
    ];

    /**
     * Review hoort bij één order.
     */
    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    /**
     * Review hoort bij één product.
     */
    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    /**
     * Review hoort bij één gebruiker.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}