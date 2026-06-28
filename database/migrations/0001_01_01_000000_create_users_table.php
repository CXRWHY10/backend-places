<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id(); 
            

            $table->string('nombres', 100);
            $table->string('primer_apellido', 50);
            $table->string('segundo_apellido', 50)->nullable(); 
            $table->string('ci', 50)->unique(); 
            $table->string('complemento', 2)->nullable();
            $table->date('fecha_nacimiento');
            $table->string('genero', 50);
            $table->string('direccion', 200)->nullable();
            $table->integer('telefono')->nullable();
            $table->integer('celular');
            $table->string('email', 100)->unique(); 
            
            
            $table->string('usuario', 50)->unique(); 
            $table->string('password'); 
            $table->string('rol', 50)->default('usuario'); 

        
            $table->rememberToken();
            $table->timestamps(); 
        });

        // Tabla interna de Laravel para cuando los usuarios olvidan su contraseña
        Schema::create('password_reset_tokens', function (Blueprint $table) {
            $table->string('email')->primary();
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });


        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->foreignId('user_id')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });
    }

   
    public function down(): void
    {
        Schema::dropIfExists('users');
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('sessions');
    }
};