<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

/**
 * Modelo Order
 * Representa las órdenes de compra realizadas por los usuarios.
 */
#[Fillable(['user_id', 'total', 'estado', 'direccion_envio'])]
class Order extends Model
{
    /**
     * Relación: Una orden pertenece a un usuario.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
