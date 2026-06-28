<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('fotos', function (Blueprint $table) {
            $table->id(); // Llave primaria
            $table->string('url', 300);
            $table->string('descripcion', 100)->nullable(); // Descripción opcional
            
            // Una foto puede pertenecer directamente a un lugar
            $table->foreignId('lugar_id')->nullable()->constrained('lugares')->onDelete('cascade');
            
            // O una foto puede pertenecer a un comentario que hizo un usuario
            $table->foreignId('comentario_id')->nullable()->constrained('comentarios')->onDelete('cascade');
            
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('fotos');
    }
};
