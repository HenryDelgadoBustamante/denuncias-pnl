<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * 
     * Este método crea la tabla 'denuncias' en la base de datos MySQL
     * con todos los campos necesarios para almacenar información de denuncias ciudadanas.
     */
    public function up(): void
    {
        Schema::create('denuncias', function (Blueprint $table) {
            // Campo ID principal, autoincremental (clave primaria)
            $table->id();
            
            // Título de la denuncia (máximo 100 caracteres, obligatorio)
            $table->string('titulo', 100);
            
            // Descripción detallada de la denuncia (máximo 255 caracteres, obligatorio)
            $table->string('descripcion', 255);
            
            // Ubicación donde ocurre el problema (máximo 150 caracteres, obligatorio)
            $table->string('ubicacion', 150);
            
            // Estado de la denuncia: 'Pendiente', 'En proceso', 'Resuelto' (máximo 20 caracteres, obligatorio)
            $table->string('estado', 20);
            
            // Nombre del ciudadano que realiza la denuncia (máximo 100 caracteres, obligatorio)
            $table->string('ciudadano', 100);
            
            // Teléfono de contacto del ciudadano (máximo 15 caracteres, obligatorio)
            $table->string('telefono_ciudadano', 15);
            
            // Fecha y hora de registro de la denuncia (se establece automáticamente al crear)
            $table->dateTime('fecha_registro')->useCurrent();
            
            // Timestamps automáticos de Laravel (created_at, updated_at)
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('denuncias');
    }
};
