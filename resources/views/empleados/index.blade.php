@extends('layout')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1>Gestión de Empleados</h1>
        <a href="{{ route('empleados.create') }}" class="btn btn-primary">Nuevo Registro</a>
    </div>

    <table class="table table-hover border">
        <thead class="table-dark">
            <tr>
                <th>Nombre</th>
                <th>Puesto</th>
                <th>Email</th>
                <th>Contratado el</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @foreach($empleados as $empleado)
                <tr>
                    <td>{{ $empleado->nombre }}</td>
                    <td>{{ $empleado->puesto }}</td>
                    <td>{{ $empleado->email }}</td>
                    <td>{{ $empleado->fecha_contratacion }}</td>
                    <td>
                        <a href="{{ route('empleados.edit', $empleado->id) }}" class="btn btn-sm btn-warning">Editar</a>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
@endsection