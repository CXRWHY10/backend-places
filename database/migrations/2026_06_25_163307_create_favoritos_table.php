<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('favoritos', function (Blueprint $table) {
            // Tabla intermedia perfecta para relacionar Usuarios y sus Lugares favoritos
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('lugar_id')->constrained('lugares')->onDelete('cascade');
            
            // Definimos una llave primaria compuesta para que un usuario no pueda agregar el mismo lugar dos veces a favoritos
            $table->primary(['user_id', 'lugar_id']);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('favoritos');
    }
};
