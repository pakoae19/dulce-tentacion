<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('configuraciones', function (Blueprint $table) {
            $table->id();
            $table->boolean('tienda_abierta')->default(true);
            $table->boolean('mostrar_barra')->default(true);
            $table->string('mensaje_barra')->default('Repostería Fina & Delivery Express - ¡Envíos gratis en compras mayores a $300 MXN!');
            $table->string('hero_titulo')->default('Postres artesanales horneados para enamorar tu paladar');
            $table->text('hero_subtitulo')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('configuraciones');
    }
};