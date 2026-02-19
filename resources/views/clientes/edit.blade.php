public function edit($id)
@extends('layout')

@section('content')
    <h1>Editar Cliente: {{ $cliente->nombre }}</h1>

    <form action="{{ route('clientes.update', $cliente->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT') <div class="mb-3">
            <label class="form-label">Nombre</label>
            <input type="text" name="nombre" class="form-control" value="{{ $cliente->nombre }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Foto Actual</label><br>
            @if($cliente->foto)
                <img src="{{ Storage::url($cliente->foto) }}" width="100" class="img-thumbnail mb-2">
            @else
                <p class="text-muted">Sin foto actual</p>
            @endif
            <input type="file" name="foto" class="form-control" accept="image/*">
        </div>

        <button type="submit" class="btn btn-warning">Actualizar Cliente</button>
        <a href="{{ route('clientes.index') }}" class="btn btn-secondary">Volver</a>
    </form>
@endsection