@extends('layout')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1>Inventario de Productos</h1>
        <a href="{{ route('productos.create') }}" class="btn btn-primary">Nuevo Producto</a>
    </div>

    <table class="table table-hover border">
    <thead class="table-dark">
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Precio</th>
            <th>Stock</th>
            <th>Ficha PDF</th> <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
        @foreach($productos as $producto)
        <tr>
            <td>{{ $producto->id }}</td>
            <td>{{ $producto->nombre }}</td>
            <td>{{ $producto->precio }}€</td>
            <td>{{ $producto->stock }} unidades</td>
            
            <td>
                @if($producto->pdf)
                    <a href="{{ asset('storage/pdfs/' . $producto->pdf) }}" target="_blank" class="btn btn-sm btn-outline-info">
                        Ver PDF
                    </a>
                @else
                    <span class="text-muted">Sin PDF</span>
                @endif
            </td>

            <td>
                <a href="{{ route('productos.edit', $producto->id) }}" class="btn btn-sm btn-warning">Editar</a>
                
                {{-- Aquí podrías añadir el botón de borrar solo para Admin --}}
                @if(auth()->user()?->role === 'admin')
                    <form action="{{ route('productos.destroy', $producto->id) }}" method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-sm btn-danger" onclick="return confirm('¿Borrar?')">Borrar</button>
                    </form>
                @endif
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection