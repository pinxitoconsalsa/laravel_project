@extends('layout')

@section('content')
    <h1>Registrar Nuevo Empleado</h1>
    <form action="{{ route('empleados.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label class="form-label">Nombre Completo</label>
            <input type="text" name="nombre" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Puesto / Cargo</label>
            <input type="text" name="puesto" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Email Corporativo</label>
            <input type="email" name="email" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Fecha de Contratación</label>
            <input type="date" name="fecha_contratacion" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-primary">Guardar Empleado</button>
    </form>
@endsection