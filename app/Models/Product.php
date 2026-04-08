<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    /**
     * Velden die ingevuld mogen worden via create() en update().
     */
    protected $fillable = [
        'name',
        'slug',
        'description',
        'type',
        'material',
        'production_time',
        'complexity',
        'durability',
        'unique_features',
        'price',
        'status',
        'user_id',
        'category_id',
    ];

    /**
     * Product hoort bij één maker.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Product hoort bij één categorie.
     */
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * Product kan meerdere orders hebben.
     */
    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    /**
     * Product kan meerdere reviews hebben.
     */
    public function reviews()
    {
        return $this->hasMany(Review::class);
    }
}