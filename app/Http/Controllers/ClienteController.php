<?php

namespace App\Http\Controllers;

use App\Models\Cliente;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ClienteController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $clientes = Cliente::all();
        return view('clientes.index', compact('clientes'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('clientes.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
{
    // 1. Validar (Aseguramos que sea una imagen y no otro tipo de archivo)
    $request->validate([
        'nombre' => 'required',
        'email' => 'required|email',
        'telefono' => 'nullable|numeric',
        'foto' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048', // máx 2MB
        'pdf' => 'nullable|mimes:pdf|max:10000', // Ejemplo para archivos PDF, máx 10MB
    ]);

    // 2. Crear el cliente con los datos del formulario
    $datosCliente = $request->all();

    // 3. Lógica de la foto
    if ($request->hasFile('foto')) {
        // Guarda la foto en storage/app/public/uploads y devuelve la ruta
        $rutaFoto = $request->file('foto')->store('uploads', 'public');
        $datosCliente['foto'] = $rutaFoto;
    }

    Cliente::create($datosCliente);

    return redirect()->route('clientes.index')->with('success', 'Cliente creado con foto');
}

    /**
     * Display the specified resource.
     */
    public function show(Cliente $cliente)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
{
    $cliente = Cliente::findOrFail($id); // Busca al cliente o da error 404
    return view('clientes.edit', compact('cliente')); // Carga la vista enviando al cliente
}

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
{
    $cliente = Cliente::findOrFail($id);
    $datos = $request->all();

    if ($request->hasFile('foto')) {
        // Opcional: Borrar la foto antigua del disco para no llenar el servidor
        // Storage::delete('public/' . $cliente->foto); 
        
        $datos['foto'] = $request->file('foto')->store('uploads', 'public');
    }

    $cliente->update($datos);

    return redirect()->route('clientes.index')->with('info', 'Cliente actualizado correctamente');
}

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
{
    $cliente = Cliente::findOrFail($id);

    // [Opcional pero recomendado] Borrar la foto del disco antes de borrar al cliente
    if ($cliente->foto) {
        Storage::disk('public')->delete($cliente->foto);
    }

    $cliente->delete();

    // Esta es la línea que te falta:
    return redirect()->route('clientes.index')->with('success', 'Cliente eliminado correctamente');
}
}
