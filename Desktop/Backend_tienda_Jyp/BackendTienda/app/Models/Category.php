<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

/**
 * Modelo Category
 * Representa las categorías de productos disponibles en la tienda.
 */
#[Fillable(['nombre'])]
class Category extends Model
{
    /**
     * Relación: Una categoría tiene muchos productos.
     */
    public function products()
    {
        return $this->hasMany(Product::class, 'categoria_id');
    }
}
