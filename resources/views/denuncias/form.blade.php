{{-- 
    Formulario parcial para crear/editar denuncias
    Este archivo se incluye en los modales de crear y editar
    Usa la variable $denuncia que puede ser null (crear) o un objeto (editar)
--}}

{{-- Campo Título --}}
<div class="mb-3">
    <label for="titulo" class="form-label">
        <i class="bi bi-card-heading"></i> Título <span class="text-danger">*</span>
    </label>
    {{-- 
        old('titulo', $denuncia->titulo ?? '') 
        - old(): mantiene el valor si hay error de validación
        - $denuncia->titulo ?? '': si existe $denuncia, usa su título, sino cadena vacía
        - Esto permite que el formulario funcione tanto para crear como editar
    --}}
    <input 
        type="text" 
        class="form-control @error('titulo') is-invalid @enderror" 
        id="titulo" 
        name="titulo" 
        value="{{ old('titulo', $denuncia->titulo ?? '') }}" 
        placeholder="Ingrese el título de la denuncia"
        required
    >
    {{-- Mostrar errores de validación si existen --}}
    @error('titulo')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

{{-- Campo Ciudadano --}}
<div class="mb-3">
    <label for="ciudadano" class="form-label">
        <i class="bi bi-person"></i> Ciudadano <span class="text-danger">*</span>
    </label>
    <input 
        type="text" 
        class="form-control @error('ciudadano') is-invalid @enderror" 
        id="ciudadano" 
        name="ciudadano" 
        value="{{ old('ciudadano', $denuncia->ciudadano ?? '') }}" 
        placeholder="Ingrese el nombre del ciudadano"
        required
    >
    @error('ciudadano')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

{{-- Campo Teléfono --}}
<div class="mb-3">
    <label for="telefono_ciudadano" class="form-label">
        <i class="bi bi-telephone"></i> Teléfono <span class="text-danger">*</span>
    </label>
    <input 
        type="text" 
        class="form-control @error('telefono_ciudadano') is-invalid @enderror" 
        id="telefono_ciudadano" 
        name="telefono_ciudadano" 
        value="{{ old('telefono_ciudadano', $denuncia->telefono_ciudadano ?? '') }}" 
        placeholder="Ingrese el teléfono de contacto"
        required
    >
    @error('telefono_ciudadano')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

{{-- Campo Descripción --}}
<div class="mb-3">
    <label for="descripcion" class="form-label">
        <i class="bi bi-file-text"></i> Descripción <span class="text-danger">*</span>
    </label>
    {{-- textarea para texto largo --}}
    <textarea 
        class="form-control @error('descripcion') is-invalid @enderror" 
        id="descripcion" 
        name="descripcion" 
        rows="3" 
        placeholder="Ingrese una descripción detallada del problema"
        required
    >{{ old('descripcion', $denuncia->descripcion ?? '') }}</textarea>
    @error('descripcion')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

{{-- Campo Ubicación --}}
<div class="mb-3">
    <label for="ubicacion" class="form-label">
        <i class="bi bi-geo-alt"></i> Ubicación <span class="text-danger">*</span>
    </label>
    <input 
        type="text" 
        class="form-control @error('ubicacion') is-invalid @enderror" 
        id="ubicacion" 
        name="ubicacion" 
        value="{{ old('ubicacion', $denuncia->ubicacion ?? '') }}" 
        placeholder="Ingrese la ubicación (ej: Calle Principal 123)"
        required
    >
    @error('ubicacion')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

{{-- Campo Fecha de Registro --}}
<div class="mb-3">
    <label for="fecha_registro" class="form-label">
        <i class="bi bi-calendar"></i> Fecha de Registro <span class="text-danger">*</span>
    </label>
    <input 
        type="date" 
        class="form-control @error('fecha_registro') is-invalid @enderror" 
        id="fecha_registro" 
        name="fecha_registro" 
        value="{{ old('fecha_registro', $denuncia ? $denuncia->fecha_registro->format('Y-m-d') : date('Y-m-d')) }}" 
        required
    >
    @error('fecha_registro')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

{{-- Campo Estado (Select/Dropdown) --}}
<div class="mb-3">
    <label for="estado" class="form-label">
        <i class="bi bi-flag"></i> Estado <span class="text-danger">*</span>
    </label>
    <select 
        class="form-select @error('estado') is-invalid @enderror" 
        id="estado" 
        name="estado" 
        required
    >
        <option value="">Seleccione un estado</option>
        {{-- 
            Opciones del select. selected se agrega si el valor coincide con el actual
            old() tiene prioridad sobre $denuncia para mantener el valor después de errores
        --}}
        <option value="Pendiente" {{ old('estado', $denuncia->estado ?? '') == 'Pendiente' ? 'selected' : '' }}>
            Pendiente
        </option>
        <option value="En proceso" {{ old('estado', $denuncia->estado ?? '') == 'En proceso' ? 'selected' : '' }}>
            En proceso
        </option>
        <option value="Resuelto" {{ old('estado', $denuncia->estado ?? '') == 'Resuelto' ? 'selected' : '' }}>
            Resuelto
        </option>
    </select>
    @error('estado')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

{{-- 
    Nota: Los campos con required son validados tanto en el cliente (HTML5) 
    como en el servidor (Laravel validation rules)
--}}

