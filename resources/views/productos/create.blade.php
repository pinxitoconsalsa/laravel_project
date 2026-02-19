@extends('layout')

@section('content')
    <h1>Añadir Nuevo Producto</h1>
    <form action="{{ route('productos.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label class="form-label">Nombre del Producto</label>
            <input type="text" name="nombre" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Descripción</label>
            <textarea name="descripcion" class="form-control"></textarea>
        </div>
        <div class="mb-3">
            <label class="form-label">Precio</label>
            <input type="number" step="0.01" name="precio" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Stock Inicial</label>
            <input type="number" name="stock" class="form-control" value="0">
        </div>
        <div class="mb-3">
            <label for="pdf" class="form-label font-bold">Ficha Técnica (PDF)</label>
            <input type="file" class="form-control" name="pdf" id="pdf" accept="application/pdf">
            <small class="text-muted">Solo se permiten archivos PDF (máx. 10MB)</small>
        </div>

    <button type="submit" class="btn btn-primary">Guardar Producto</button>
    </form>
@endsection