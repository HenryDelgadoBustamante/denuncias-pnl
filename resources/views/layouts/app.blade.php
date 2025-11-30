<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'PNL - Denuncias')</title>
    
    <!-- Bootstrap 5 CSS desde CDN -->
    <!-- Bootstrap es un framework CSS que proporciona componentes y utilidades responsive -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Bootstrap Icons para iconos -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    
    <style>
        /* Estilos personalizados para mejorar la apariencia */
        body {
            background-color: #f8f9fa; /* Color de fondo gris claro */
        }
        .navbar {
            background-color: #0d6efd !important; /* Azul de Bootstrap */
        }
        .table-responsive {
            background-color: white; /* Fondo blanco para la tabla */
            border-radius: 8px; /* Bordes redondeados */
            padding: 20px; /* Espaciado interno */
            box-shadow: 0 2px 4px rgba(0,0,0,0.1); /* Sombra sutil */
        }
    </style>
</head>
<body>
    <!-- Navbar: Barra de navegación superior -->
    <!-- navbar-expand-lg: se expande en pantallas grandes, se colapsa en móviles -->
    <!-- navbar-dark bg-primary: tema oscuro con fondo azul -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container-fluid">
            <!-- Título de la aplicación -->
            <a class="navbar-brand" href="{{ route('denuncias.index') }}">
                <i class="bi bi-shield-check"></i> PNL - Denuncias
            </a>
            
            <!-- Botón hamburguesa para móviles (se muestra solo en pantallas pequeñas) -->
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <!-- Menú de navegación (se colapsa en móviles) -->
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link active" href="{{ route('denuncias.index') }}">
                            <i class="bi bi-list-ul"></i> Denuncias
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Contenedor principal: my-4 agrega margen vertical -->
    <!-- @yield('content') es donde se insertará el contenido de las vistas hijas -->
    <div class="container my-4">
        <!-- Mensajes de sesión (éxito, error, etc.) -->
        <!-- Laravel almacena mensajes en la sesión usando with() en los controladores -->
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="bi bi-check-circle"></i> {{ session('success') }}
                <!-- Botón para cerrar el mensaje -->
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="bi bi-exclamation-triangle"></i> {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <!-- Contenido de las vistas hijas (index, create, edit, etc.) -->
        @yield('content')
    </div>

    <!-- Bootstrap 5 JavaScript desde CDN -->
    <!-- Necesario para que funcionen los componentes interactivos (modales, dropdowns, etc.) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- jQuery (opcional, útil para manipulación del DOM) -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    
    <!-- Scripts adicionales que puedan necesitar las vistas hijas -->
    @yield('scripts')
</body>
</html>

