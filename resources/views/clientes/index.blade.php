@extends('layout')

@section('content')
    <style>
        .zoom-foto {
            transition: transform .3s; 
            cursor: pointer;
            box-shadow: 0 2px 5px rgba(0,0,0,0.2);
            object-fit: cover;
        }
        .zoom-foto:hover {
            transform: scale(3); 
            position: relative;
            z-index: 100;
            box-shadow: 0 5px 15px rgba(0,0,0,0.3);
        }
    </style>

    <div class="alert alert-info">
        Tu rol actual es: {{ auth()->user()->role ?? 'No logueado' }}
    </div>

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1>Lista de Clientes</h1>
        <a href="{{ route('clientes.create') }}" class="btn btn-primary">Nuevo Cliente</a>
    </div>

    <table class="table table-striped text-center align-middle">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Foto</th> <th>Nombre</th>
                <th>Email</th>
                <th>Teléfono</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @foreach($clientes as $cliente)
                <tr>
                    <td>{{ $cliente->id }}</td>
                    
                    <td>
                        @if($cliente->foto)
                            <a href="{{ route('clientes.edit', $cliente->id) }}">
                                <img src="{{ Storage::url($cliente->foto) }}" 
                                     alt="Foto" 
                                     class="rounded zoom-foto" 
                                     width="45" height="45"
                                     title="Clic para editar">
                            </a>
                        @else
                            <span class="text-muted" style="font-size: 0.8rem;">Sin foto</span>
                        @endif
                    </td>

                    <td>{{ $cliente->nombre }}</td>
                    <td>{{ $cliente->email }}</td>
                    <td>{{ $cliente->telefono }}</td>
                    <td>
                        @if(auth()->user()?->role === 'admin')

                            <a href="{{ route('clientes.edit', $cliente->id) }}" class="btn btn-sm btn-warning">Editar</a>
                        
                            <form action="{{ route('clientes.destroy', $cliente->id) }}" method="POST" style="display:inline">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-danger" onclick="return confirm('¿Estás seguro?')">Borrar</button>
                            </form>
                        @endif                  
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
@endsection