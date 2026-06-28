<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('lugares', function (Blueprint $table) {
            $table->id(); // Llave primaria autoincremental (id_lugares)
            $table->string('nombre', 200);
            $table->text('descripcion'); // Usamos text para descripciones largas sin límite estricto
            $table->string('provincia', 100);
            $table->string('municipio', 100);
            $table->string('departamento', 100);
            $table->string('ubicacion', 300);
            
            // Los campos decimales de latitud y longitud los optimizamos para coordenadas GPS reales:
            // 10 dígitos en total, de los cuales 7 son decimales (precisión de centímetros en mapas)
            $table->decimal('latitud', 10, 7); 
            $table->decimal('longitud', 10, 7);
            
            $table->string('url', 300); // URL de la imagen principal del lugar
            $table->timestamps(); // Crea created_at y updated_at automáticamente
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lugares');
    }
};
