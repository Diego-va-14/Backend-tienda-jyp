<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

/**
 * Modelo Product
 * Representa los productos disponibles en la tienda.
 */
#[Fillable(['nombre', 'descripcion', 'precio', 'stock', 'imagen_url', 'categoria_id'])]
class Product extends Model
{
    /**
     * Relación: Un producto pertenece a una categoría.
     */
    public function category()
    {
        return $this->belongsTo(Category::class, 'categoria_id');
    }

    /**
     * Relación: Un producto tiene muchas reseñas.
     */
    public function reviews()
    {
        return $this->hasMany(Review::class);
    }
}
