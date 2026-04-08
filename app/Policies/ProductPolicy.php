<?php

namespace App\Policies;

use App\Models\Product;
use App\Models\User;

class ProductPolicy
{
    /**
     * Mag gebruiker productlijsten zien?
     */
    public function viewAny(User $user): bool
    {
        return $user->hasRole('moderator') || $user->hasRole('maker');
    }

    /**
     * Mag gebruiker 1 product zien?
     */
    public function view(User $user, Product $product): bool
    {
        if ($user->hasRole('moderator')) {
            return true;
        }

        if ($user->hasRole('maker')) {
            return $user->id === $product->user_id;
        }

        return false;
    }

    /**
     * Mag gebruiker producten aanmaken?
     */
    public function create(User $user): bool
    {
        return $user->hasRole('moderator') || $user->hasRole('maker');
    }

    /**
     * Mag gebruiker product updaten?
     */
    public function update(User $user, Product $product): bool
    {
        if ($user->hasRole('moderator')) {
            return true;
        }

        if ($user->hasRole('maker')) {
            return $user->id === $product->user_id;
        }

        return false;
    }

    /**
     * Mag gebruiker product verwijderen?
     */
    public function delete(User $user, Product $product): bool
    {
        if ($user->hasRole('moderator')) {
            return true;
        }

        if ($user->hasRole('maker')) {
            return $user->id === $product->user_id;
        }

        return false;
    }

    public function restore(User $user, Product $product): bool
    {
        return false;
    }

    public function forceDelete(User $user, Product $product): bool
    {
        return false;
    }
}