<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory;

    /**
     * Velden die ingevuld mogen worden
     */
    protected $fillable = [
        'name',
        'description',
    ];

    /**
     * Een categorie heeft meerdere producten
     */
    public function products()
    {
        return $this->hasMany(Product::class);
    }
}