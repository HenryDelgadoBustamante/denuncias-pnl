{{-- 
    Vista principal: Lista de denuncias
    Extiende el layout app.blade.php y muestra una tabla con todas las denuncias
--}}

@extends('layouts.app')

@section('title', 'Denuncias - PNL')

@section('content')
{{-- Encabezado de la página con título y botón para crear nueva denuncia --}}
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3">
        <i class="bi bi-list-ul"></i> Denuncias
    </h1>
    {{-- Botón que abre el modal para crear una nueva denuncia --}}
    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalCrear">
        <i class="bi bi-plus-circle"></i> Nuevo
    </button>
</div>

{{-- Formulario de búsqueda --}}
<div class="card mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('denuncias.index') }}" class="row g-3">
            <div class="col-md-10">
                {{-- 
                    Campo de búsqueda: mantiene el valor actual si existe
                    name="buscar" corresponde al parámetro que recibe el controlador
                --}}
                <input 
                    type="text" 
                    class="form-control" 
                    name="buscar" 
                    placeholder="Buscar por título, ciudadano o ubicación..." 
                    value="{{ $buscar ?? '' }}"
                >
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-primary w-100">
                    <i class="bi bi-search"></i> Buscar
                </button>
            </div>
            {{-- Botón para limpiar la búsqueda --}}
            @if($buscar ?? '')
                <div class="col-12">
                    <a href="{{ route('denuncias.index') }}" class="btn btn-outline-secondary btn-sm">
                        <i class="bi bi-x-circle"></i> Limpiar búsqueda
                    </a>
                </div>
            @endif
        </form>
    </div>
</div>

{{-- Tabla de denuncias --}}
<div class="table-responsive">
    <table class="table table-striped table-hover">
        <thead class="table-dark">
            <tr>
                <th style="width: 120px;">Opciones</th>
                <th>ID</th>
                <th>Título</th>
                <th>Descripción</th>
                <th>Ubicación</th>
                <th>Ciudadano</th>
                <th>Teléfono</th>
                <th>Fecha</th>
                <th>Estado</th>
            </tr>
        </thead>
        <tbody>
            {{-- Verificar si hay denuncias para mostrar --}}
            @forelse($denuncias as $denuncia)
                <tr>
                    {{-- Columna de opciones: botones editar y eliminar --}}
                    <td>
                        {{-- Botón editar: abre modal con datos de la denuncia --}}
                        <button 
                            type="button" 
                            class="btn btn-sm btn-warning" 
                            data-bs-toggle="modal" 
                            data-bs-target="#modalEditar"
                            onclick="cargarDatosEditar({{ $denuncia->id }}, '{{ addslashes($denuncia->titulo) }}', '{{ addslashes($denuncia->ciudadano) }}', '{{ addslashes($denuncia->telefono_ciudadano) }}', '{{ addslashes($denuncia->descripcion) }}', '{{ addslashes($denuncia->ubicacion) }}', '{{ $denuncia->fecha_registro->format('Y-m-d') }}', '{{ $denuncia->estado }}')"
                            title="Editar"
                        >
                            <i class="bi bi-pencil"></i>
                        </button>
                        
                        {{-- Botón eliminar: abre modal de confirmación --}}
                        <button 
                            type="button" 
                            class="btn btn-sm btn-danger" 
                            data-bs-toggle="modal" 
                            data-bs-target="#modalEliminar"
                            onclick="cargarDatosEliminar({{ $denuncia->id }}, '{{ addslashes($denuncia->titulo) }}')"
                            title="Eliminar"
                        >
                            <i class="bi bi-trash"></i>
                        </button>
                    </td>
                    <td>{{ $denuncia->id }}</td>
                    <td><strong>{{ $denuncia->titulo }}</strong></td>
                    <td>{{ Str::limit($denuncia->descripcion, 50) }}</td> {{-- Limita a 50 caracteres --}}
                    <td>{{ $denuncia->ubicacion }}</td>
                    <td>{{ $denuncia->ciudadano }}</td>
                    <td>{{ $denuncia->telefono_ciudadano }}</td>
                    <td>{{ $denuncia->fecha_registro->format('d/m/Y') }}</td> {{-- Formato fecha español --}}
                    {{-- Estado con badge de color según el valor --}}
                    <td>
                        @if($denuncia->estado == 'Pendiente')
                            <span class="badge bg-warning">{{ $denuncia->estado }}</span>
                        @elseif($denuncia->estado == 'En proceso')
                            <span class="badge bg-info">{{ $denuncia->estado }}</span>
                        @else
                            <span class="badge bg-success">{{ $denuncia->estado }}</span>
                        @endif
                    </td>
                </tr>
            @empty
                {{-- Mensaje si no hay denuncias --}}
                <tr>
                    <td colspan="9" class="text-center py-4">
                        <i class="bi bi-inbox" style="font-size: 3rem; color: #ccc;"></i>
                        <p class="mt-2 text-muted">No se encontraron denuncias.</p>
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

{{-- Paginación --}}
{{-- 
    Usamos el tema 'bootstrap-5' para que la paginación use los estilos de Bootstrap 5
    onEachSide(1) limita a mostrar solo 1 página a cada lado de la página actual
    Esto mantiene la paginación limpia y no muestra demasiados números
--}}
@if($denuncias->hasPages())
    <div class="d-flex justify-content-center mt-4 mb-4">
        {{ $denuncias->onEachSide(1)->links('pagination::bootstrap-5') }}
    </div>
@endif

{{-- ============================================ --}}
{{-- MODAL: Crear Nueva Denuncia --}}
{{-- ============================================ --}}
<div class="modal fade" id="modalCrear" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title">
                    <i class="bi bi-plus-circle"></i> Nueva Denuncia
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            {{-- Formulario para crear denuncia --}}
            <form action="{{ route('denuncias.store') }}" method="POST">
                @csrf {{-- Token CSRF para protección contra ataques --}}
                <div class="modal-body">
                    {{-- Incluir el formulario parcial --}}
                    @include('denuncias.form', ['denuncia' => null])
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="bi bi-x"></i> Cerrar
                    </button>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save"></i> Guardar
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- ============================================ --}}
{{-- MODAL: Editar Denuncia --}}
{{-- ============================================ --}}
<div class="modal fade" id="modalEditar" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-warning text-dark">
                <h5 class="modal-title">
                    <i class="bi bi-pencil"></i> Editar Denuncia
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            {{-- Formulario para editar denuncia --}}
            {{-- El action se llena dinámicamente con JavaScript --}}
            <form id="formEditar" method="POST">
                @csrf
                @method('PUT') {{-- Laravel usa PUT para actualizar --}}
                <div class="modal-body">
                    {{-- El formulario se llena dinámicamente con JavaScript --}}
                    <div id="contenidoFormEditar">
                        {{-- Se carga aquí el formulario con los datos --}}
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="bi bi-x"></i> Cerrar
                    </button>
                    <button type="submit" class="btn btn-warning">
                        <i class="bi bi-save"></i> Actualizar
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- ============================================ --}}
{{-- MODAL: Eliminar Denuncia --}}
{{-- ============================================ --}}
<div class="modal fade" id="modalEliminar" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title">
                    <i class="bi bi-exclamation-triangle"></i> Eliminar Denuncia
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>¿Está seguro de que desea eliminar la siguiente denuncia?</p>
                <div class="alert alert-warning">
                    <strong id="tituloEliminar"></strong>
                </div>
                <p class="text-danger"><small>Esta acción no se puede deshacer.</small></p>
            </div>
            {{-- Formulario para eliminar --}}
            <form id="formEliminar" method="POST">
                @csrf
                @method('DELETE') {{-- Laravel usa DELETE para eliminar --}}
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="bi bi-x"></i> Cancelar
                    </button>
                    <button type="submit" class="btn btn-danger">
                        <i class="bi bi-trash"></i> Eliminar
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection

{{-- Sección de scripts JavaScript --}}
@section('scripts')
<script>
    /**
     * Función para cargar datos en el modal de edición
     * Se ejecuta cuando se hace clic en el botón "Editar"
     */
    function cargarDatosEditar(id, titulo, ciudadano, telefono, descripcion, ubicacion, fecha, estado) {
        // Actualizar la acción del formulario con la ruta correcta
        document.getElementById('formEditar').action = `/denuncias/${id}`;
        
        // Crear el HTML del formulario con los datos de la denuncia
        const formHTML = `
            <div class="mb-3">
                <label for="titulo_edit" class="form-label">Título <span class="text-danger">*</span></label>
                <input type="text" class="form-control" id="titulo_edit" name="titulo" value="${titulo}" required>
            </div>
            <div class="mb-3">
                <label for="ciudadano_edit" class="form-label">Ciudadano <span class="text-danger">*</span></label>
                <input type="text" class="form-control" id="ciudadano_edit" name="ciudadano" value="${ciudadano}" required>
            </div>
            <div class="mb-3">
                <label for="telefono_edit" class="form-label">Teléfono <span class="text-danger">*</span></label>
                <input type="text" class="form-control" id="telefono_edit" name="telefono_ciudadano" value="${telefono}" required>
            </div>
            <div class="mb-3">
                <label for="descripcion_edit" class="form-label">Descripción <span class="text-danger">*</span></label>
                <textarea class="form-control" id="descripcion_edit" name="descripcion" rows="3" required>${descripcion}</textarea>
            </div>
            <div class="mb-3">
                <label for="ubicacion_edit" class="form-label">Ubicación <span class="text-danger">*</span></label>
                <input type="text" class="form-control" id="ubicacion_edit" name="ubicacion" value="${ubicacion}" required>
            </div>
            <div class="mb-3">
                <label for="fecha_edit" class="form-label">Fecha de Registro <span class="text-danger">*</span></label>
                <input type="date" class="form-control" id="fecha_edit" name="fecha_registro" value="${fecha}" required>
            </div>
            <div class="mb-3">
                <label for="estado_edit" class="form-label">Estado <span class="text-danger">*</span></label>
                <select class="form-select" id="estado_edit" name="estado" required>
                    <option value="">Seleccione un estado</option>
                    <option value="Pendiente" ${estado === 'Pendiente' ? 'selected' : ''}>Pendiente</option>
                    <option value="En proceso" ${estado === 'En proceso' ? 'selected' : ''}>En proceso</option>
                    <option value="Resuelto" ${estado === 'Resuelto' ? 'selected' : ''}>Resuelto</option>
                </select>
            </div>
        `;
        
        // Insertar el formulario en el modal
        document.getElementById('contenidoFormEditar').innerHTML = formHTML;
    }

    /**
     * Función para cargar datos en el modal de eliminación
     * Se ejecuta cuando se hace clic en el botón "Eliminar"
     */
    function cargarDatosEliminar(id, titulo) {
        // Actualizar la acción del formulario con la ruta correcta
        document.getElementById('formEliminar').action = `/denuncias/${id}`;
        
        // Mostrar el título de la denuncia a eliminar
        document.getElementById('tituloEliminar').textContent = titulo;
    }
</script>
@endsection

