<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Configuracion extends Model
{
    protected $table = 'configuraciones';

    protected $fillable = [
        'tienda_abierta', 'mostrar_barra', 'mensaje_barra',
        'hero_titulo', 'hero_subtitulo'
    ];
}