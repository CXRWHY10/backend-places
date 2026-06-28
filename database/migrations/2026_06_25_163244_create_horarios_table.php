<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('horarios', function (Blueprint $table) {
            $table->id(); // Llave primaria
            
            // Relación con la tabla "lugares". Si se elimina un lugar, se borran sus horarios (onDelete cascade)
            $table->foreignId('lugar_id')->constrained('lugares')->onDelete('cascade');
            
            $table->string('dia', 50); // Lunes, Martes, etc.
            $table->time('apertura'); // Tipo TIME para horas exactas de apertura
            $table->time('cierre');   // Tipo TIME para horas exactas de cierre
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('horarios');
    }
};