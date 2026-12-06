<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Producto extends Model
{
    protected $fillable = [
        'nombre',
        'descripcion_corta',
        'descripcion_detallada',
        'precio',
        'stock',
        'activo',
        'tiempo_entrega',
        'porciones',
        'imagen',
        'tags',
    ];
}