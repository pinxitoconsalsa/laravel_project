<?php

namespace App\Http\Controllers;

use App\Models\Producto;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ProductoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $productos = Producto::all();
        return view('productos.index', compact('productos'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('productos.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // 1. Validación (Añadimos el PDF)
        $request->validate([
            'nombre' => 'required',
            'foto' => 'image|mimes:jpg,png|max:2048',
            'pdf' => 'nullable|mimes:pdf|max:10000', // Máximo 10MB
        ]);

        $datos = $request->all();

        // 2. Gestión del PDF (Igual que la foto pero en carpeta 'pdfs')
        if ($request->hasFile('pdf')) {
            $nombrePdf = time() . '_' . $request->file('pdf')->getClientOriginalName();
            $rutaPdf = $request->file('pdf')->storeAs('public/pdfs', $nombrePdf);
            $datos['pdf'] = $nombrePdf;
        }

        Producto::create($datos);

        return redirect()->route('productos.index')->with('success', 'Producto y PDF guardados');
    }

    /**
     * Display the specified resource.
     */
    public function show(Producto $producto)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Producto $producto)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Producto $producto)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Producto $producto)
    {
        //
    }
}
