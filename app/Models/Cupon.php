<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cupon extends Model
{
    protected $table = 'cupones';

    protected $fillable = [
        'codigo', 'tipo', 'valor', 'minimo_compra',
        'usos_actuales', 'limite_usos', 'activo'
    ];
}