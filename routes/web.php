<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DenunciaController;

/**
 * Rutas de la aplicación
 * 
 * Este archivo define todas las rutas HTTP de la aplicación.
 * Las rutas resource generan automáticamente múltiples rutas para operaciones CRUD.
 */

// Ruta raíz: redirige a la lista de denuncias
// Cuando el usuario accede a la URL principal (/), se redirige a /denuncias
Route::get('/', function () {
    return redirect()->route('denuncias.index');
});

/**
 * Rutas Resource para Denuncias
 * 
 * Route::resource() crea automáticamente 7 rutas:
 * - GET    /denuncias          -> index()    (lista)
 * - GET    /denuncias/create   -> create()   (formulario crear) - EXCLUIDA
 * - POST   /denuncias          -> store()    (guardar nuevo)
 * - GET    /denuncias/{id}     -> show()     (mostrar uno) - EXCLUIDA
 * - GET    /denuncias/{id}/edit -> edit()    (formulario editar) - EXCLUIDA
 * - PUT    /denuncias/{id}     -> update()   (actualizar)
 * - DELETE /denuncias/{id}     -> destroy()  (eliminar)
 * 
 * except(['create','edit','show']) excluye esas rutas porque usamos modales
 * en lugar de páginas separadas para crear/editar.
 */
Route::resource('denuncias', DenunciaController::class)->except(['create', 'edit', 'show']);
