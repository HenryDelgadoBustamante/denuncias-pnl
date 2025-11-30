<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Modelo Denuncia
 * 
 * Este modelo representa la entidad "Denuncia" en la base de datos.
 * Utiliza Eloquent ORM de Laravel para interactuar con la tabla 'denuncias'.
 */
class Denuncia extends Model
{
    /**
     * Especifica el nombre de la tabla en la base de datos.
     * Por defecto, Eloquent usa el nombre plural del modelo en minúsculas,
     * pero aquí lo especificamos explícitamente para mayor claridad.
     */
    protected $table = 'denuncias';

    /**
     * Campos que pueden ser asignados masivamente (mass assignment).
     * Estos son los campos que se pueden llenar usando métodos como create() o fill().
     * Esto es una medida de seguridad para evitar que se asignen campos no deseados.
     */
    protected $fillable = [
        'titulo',              // Título de la denuncia
        'descripcion',         // Descripción detallada
        'ubicacion',           // Ubicación del problema
        'estado',              // Estado: Pendiente, En proceso, Resuelto
        'ciudadano',           // Nombre del ciudadano
        'telefono_ciudadano',  // Teléfono de contacto
        'fecha_registro',      // Fecha de registro
    ];

    /**
     * Casts de atributos para conversión automática de tipos.
     * 'fecha_registro' se convierte automáticamente a Carbon (objeto de fecha/hora)
     * para facilitar su manipulación en las vistas.
     */
    protected $casts = [
        'fecha_registro' => 'datetime',
    ];
}
