<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

/**
 * Modelo Review
 * Representa las reseñas y calificaciones de productos por usuarios.
 */
#[Fillable(['user_id', 'product_id', 'rating', 'comentario'])]
class Review extends Model
{
    /**
     * Relación: Una reseña pertenece a un usuario.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relación: Una reseña pertenece a un producto.
     */
    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
