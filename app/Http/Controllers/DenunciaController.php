<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Denuncia;
use Illuminate\Http\Request;

/**

 */
class DenunciaController extends Controller
{
    /**

     * 
     * @param Request $request - Objeto que contiene los parámetros de la petición HTTP
     * @return \Illuminate\View\View - Vista con las denuncias paginadas
     */
    public function index(Request $request)
    {
        // Obtener el parámetro 'buscar' de la URL (ej: /denuncias?buscar=bache)
        $buscar = $request->get('buscar');

        // Iniciar la consulta a la base de datos
        $query = Denuncia::query();

        // Si hay un término de búsqueda, aplicar filtros
        if ($buscar) {
            // where() permite buscar en múltiples columnas usando OR
            // El operador LIKE permite búsquedas parciales (ej: "bache" encuentra "Bache en calle")
            $query->where(function($q) use ($buscar) {
                $q->where('titulo', 'LIKE', "%{$buscar}%")        // Busca en título
                  ->orWhere('ciudadano', 'LIKE', "%{$buscar}%")    // Busca en ciudadano
                  ->orWhere('ubicacion', 'LIKE', "%{$buscar}%");   // Busca en ubicación
            });
        }

        // Ordenar por ID descendente (las más recientes primero) y paginar (5 por página)
        // paginate() retorna un objeto con los datos y métodos para la paginación
        $denuncias = $query->orderBy('id', 'desc')->paginate(5);

        // Retornar la vista con los datos. El método compact() crea un array asociativo
        // con la variable 'denuncias' que estará disponible en la vista
        return view('denuncias.index', compact('denuncias', 'buscar'));
    }

    /**
     * Almacena una nueva denuncia en la base de datos.
     * 
     * Este método:
     * 1. Valida los datos recibidos del formulario
     * 2. Crea una nueva denuncia en la base de datos
     * 3. Redirige a la lista con un mensaje de éxito
     * 
     * @param Request $request - Datos del formulario (POST)
     * @return \Illuminate\Http\RedirectResponse - Redirección a la lista de denuncias
     */
    public function store(Request $request)
    {
        // Validar los datos recibidos del formulario
        // Si la validación falla, Laravel automáticamente redirige de vuelta con errores
        $validated = $request->validate([
            'titulo' => 'required|string|max:100',                    // Obligatorio, texto, máximo 100 caracteres
            'descripcion' => 'required|string|max:255',              // Obligatorio, texto, máximo 255 caracteres
            'ubicacion' => 'required|string|max:150',                // Obligatorio, texto, máximo 150 caracteres
            'ciudadano' => 'required|string|max:100',                // Obligatorio, texto, máximo 100 caracteres
            'telefono_ciudadano' => 'required|string|max:15',        // Obligatorio, texto, máximo 15 caracteres
            'fecha_registro' => 'required|date',                      // Obligatorio, formato fecha válido
            'estado' => 'required|in:Pendiente,En proceso,Resuelto', // Obligatorio, solo estos valores permitidos
        ]);


        Denuncia::create($validated);


        return redirect()->route('denuncias.index')
            ->with('success', 'Denuncia creada exitosamente.');
    }

    /**

     * 
     * @param Request 
     * @param Denuncia 
     * @return \Illuminate\Http\RedirectResponse - Redirección a la lista de denuncias
     */
    public function update(Request $request, Denuncia $denuncia)
    {
        
        $validated = $request->validate([
            'titulo' => 'required|string|max:100',
            'descripcion' => 'required|string|max:255',
            'ubicacion' => 'required|string|max:150',
            'ciudadano' => 'required|string|max:100',
            'telefono_ciudadano' => 'required|string|max:15',
            'fecha_registro' => 'required|date',
            'estado' => 'required|in:Pendiente,En proceso,Resuelto',
        ]);

  
        $denuncia->update($validated);

    
        return redirect()->route('denuncias.index')
            ->with('success', 'Denuncia actualizada exitosamente.');
    }

    /**
     * 
     * @param Denuncia 
     * @return RedirectResponse 
     */
    public function destroy(Denuncia $denuncia)
    {
        
        $denuncia->delete();

   
        return redirect()->route('denuncias.index')
            ->with('success', 'Denuncia eliminada exitosamente.');
    }
}
