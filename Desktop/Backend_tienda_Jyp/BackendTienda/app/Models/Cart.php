<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

/**
 * Modelo Cart
 * Representa el carrito de compras de un usuario.
 */
#[Fillable(['user_id'])]
class Cart extends Model
{
    /**
     * Relación: Un carrito pertenece a un usuario.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
