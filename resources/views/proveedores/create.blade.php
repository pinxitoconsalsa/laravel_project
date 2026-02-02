@extends('layout')

@section('content')
    <h1>Añadir Nuevo Proveedor</h1>
    <form action="{{ route('proveedores.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label class="form-label">Nombre de la Empresa</label>
            <input type="text" name="nombre_empresa" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Persona de Contacto</label>
            <input type="text" name="contacto_persona" class="form-control">
        </div>
        <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control">
        </div>
        <div class="mb-3">
            <label class="form-label">Teléfono</label>
            <input type="text" name="telefono" class="form-control">
        </div>
        <button type="submit" class="btn btn-primary">Guardar Proveedor</button>
    </form>
@endsection