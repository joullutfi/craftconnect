<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    /**
     * Velden die ingevuld mogen worden.
     */
    protected $fillable = [
        'buyer_id',
        'maker_id',
        'product_id',
        'price',
        'status',
        'status_message',
    ];

    /**
     * De koper van de bestelling.
     */
    public function buyer()
    {
        return $this->belongsTo(User::class, 'buyer_id');
    }

    /**
     * De maker van het product.
     */
    public function maker()
    {
        return $this->belongsTo(User::class, 'maker_id');
    }

    /**
     * Het bestelde product.
     */
    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    /**
     * Een bestelling kan één review hebben.
     */
    public function review()
    {
        return $this->hasOne(Review::class);
    }
}