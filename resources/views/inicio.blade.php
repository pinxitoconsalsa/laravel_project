@extends('layout')

@section('content')
<div class="text-center py-5">
    <h1 class="display-4 fw-bold">CRMONTERO</h1>
    <p class="lead text-muted">Bienvenido al sistema de gestión. Seleccione un módulo para comenzar.</p>
</div>

<div class="row g-4 justify-content-center">
    <div class="col-md-4">
        <div class="card h-100 shadow-sm border-primary">
            <div class="card-body text-center">
                <h5 class="card-title">Clientes</h5>
                <p class="card-text text-muted">Gestione su cartera de clientes y contactos.</p>
                <a href="{{ route('clientes.index') }}" class="btn btn-primary">Entrar</a>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card h-100 shadow-sm border-success">
            <div class="card-body text-center">
                <h5 class="card-title">Productos</h5>
                <p class="card-text text-muted">Control de inventario y precios de venta.</p>
                <a href="{{ route('productos.index') }}" class="btn btn-success">Entrar</a>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card h-100 shadow-sm border-info">
            <div class="card-body text-center">
                <h5 class="card-title">Empleados</h5>
                <p class="card-text text-muted">Administre el personal y puestos de trabajo.</p>
                <a href="{{ route('empleados.index') }}" class="btn btn-info text-white">Entrar</a>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card h-100 shadow-sm border-warning">
            <div class="card-body text-center">
                <h5 class="card-title">Proveedores</h5>
                <p class="card-text text-muted">Registro de empresas proveedoras y contacto.</p>
                <a href="{{ route('proveedores.index') }}" class="btn btn-warning text-white">Entrar</a>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card h-100 shadow-sm border-secondary">
            <div class="card-body text-center">
                <h5 class="card-title">Categorías</h5>
                <p class="card-text text-muted">Clasifique sus productos y servicios.</p>
                <a href="{{ route('categorias.index') }}" class="btn btn-secondary">Entrar</a>
            </div>
        </div>
    </div>

    <div class="d-flex justify-content-end p-3">
    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit" class="btn btn-danger shadow-sm">
            <i class="fas fa-sign-out-alt"></i> Cerrar Sesión ({{ auth()->user()->name }})
        </button>
    </form>
</div>

</div>
@endsection