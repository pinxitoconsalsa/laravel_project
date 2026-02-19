<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CRMONTERO</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css">

    <style>
        body { overflow-x: hidden; background-color: #f8f9fa; }
        /* Estilos del Sidebar */
        #sidebar {
            min-width: 250px;
            max-width: 250px;
            min-height: 100vh;
            background: #212529;
            color: #fff;
            transition: all 0.3s;
            position: fixed;
        }
        #sidebar .sidebar-header { padding: 20px; background: #1a1d20; }
        #sidebar ul p { color: #fff; padding: 10px; }
        #sidebar ul li a {
            padding: 15px 20px;
            display: block;
            color: #adb5bd;
            text-decoration: none;
        }
        #sidebar ul li a:hover { color: #fff; background: #343a40; }
        #sidebar ul li.active > a { color: #fff; background: #0d6efd; }
        
        /* Ajuste del contenido principal */
        #content {
            width: calc(100% - 250px);
            margin-left: 250px;
            min-height: 100vh;
            transition: all 0.3s;
            padding: 40px;
        }
    </style>
</head>
<body>

    <div class="d-flex">
        <nav id="sidebar">
            <div class="sidebar-header">
                <h3 class="mb-0"><i class="bi bi-speedometer2 me-2"></i>CRMONTERO</h3>
            </div>

            <ul class="list-unstyled components">
                <li class="{{ Request::is('/') ? 'active' : '' }}">
                    <a href="/"><i class="bi bi-house-door me-2"></i> Inicio</a>
                </li>
                <li class="{{ Request::is('clientes*') ? 'active' : '' }}">
                    <a href="{{ route('clientes.index') }}"><i class="bi bi-people me-2"></i> Clientes</a>
                </li>
                <li class="{{ Request::is('productos*') ? 'active' : '' }}">
                    <a href="{{ route('productos.index') }}"><i class="bi bi-box-seam me-2"></i> Productos</a>
                </li>
                <li class="{{ Request::is('proveedores*') ? 'active' : '' }}">
                    <a href="{{ route('proveedores.index') }}"><i class="bi bi-truck me-2"></i> Proveedores</a>
                </li>
                <li class="{{ Request::is('empleados*') ? 'active' : '' }}">
                    <a href="{{ route('empleados.index') }}"><i class="bi bi-person-badge me-2"></i> Empleados</a>
                </li>
                <li class="{{ Request::is('categorias*') ? 'active' : '' }}">
                    <a href="{{ route('categorias.index') }}"><i class="bi bi-tags me-2"></i> Categorías</a>
                </li>
            </ul>
        </nav>

        <div id="content">
            <div class="card shadow-sm border-0 p-4">
                @yield('content')
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.7.0.js"></script>
    <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>

    <script>
        $(document).ready(function() {
            // Esto activa DataTables en todas tus tablas con la clase 'table'
            $('.table').DataTable({
                "language": {
                "url": "https://cdn.datatables.net/plug-ins/1.13.7/i18n/es-ES.json"
                }
            });
        });
    </script>
</body>
</html>