<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('comentarios', function (Blueprint $table) {
            $table->id(); // Llave primaria
            $table->string('comentario', 500);
            $table->integer('calificacion'); // Puntuación (ej: de 1 a 5 estrellas)
            $table->date('fecha_de_comentario');
            
            // Relación con el Usuario (Quien comenta) y el Lugar (Dónde comenta)
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('lugar_id')->constrained('lugares')->onDelete('cascade');
            
            // Para los recomentarios (respuestas): Hacemos una relación recursiva a esta misma tabla.
            // Puede ser NULL porque un comentario principal no es respuesta de nadie.
            $table->foreignId('id_recomentarios')->nullable()->constrained('comentarios')->onDelete('cascade');
            
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('comentarios');
    }
};
