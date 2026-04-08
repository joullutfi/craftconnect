<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Role extends Model
{
    use HasFactory;

    /**
     * Velden die met create() of update() ingevuld mogen worden.
     */
    protected $fillable = [
        'name',
        'description',
    ];

    /**
     * Een rol kan meerdere gebruikers hebben.
     */
    public function users()
    {
        return $this->hasMany(User::class);
    }
}