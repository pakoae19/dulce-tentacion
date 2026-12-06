<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pedido extends Model
{
    protected $fillable = [
        'folio', 'user_id', 'cliente_nombre', 'cliente_telefono',
        'direccion_entrega', 'notas', 'subtotal', 'descuento',
        'total', 'metodo_pago', 'estado_pago', 'estado_pedido'
    ];

    public function detalles()
    {
        return $this->hasMany(DetallePedido::class);
    }
}