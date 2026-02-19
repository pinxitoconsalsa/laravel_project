<?php
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ClienteController;
use App\Http\Controllers\ProductoController;
use App\Http\Controllers\VentaController;
use App\Http\Controllers\EmpleadoController;
use App\Http\Controllers\ProveedorController;
use App\Http\Controllers\CategoriaController;


Route::get('/', function () {
    return view('inicio'); 
})->middleware(['auth']); // El middleware asegura que solo entren logueados

Route::get('/dashboard', function () {
    return redirect('/'); // Te manda a tu menú principal automáticamente
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::resource('clientes', ClienteController::class);
    Route::resource('productos', ProductoController::class);
    Route::resource('ventas', VentaController::class);
    Route::resource('empleados', EmpleadoController::class);
    Route::resource('proveedores', ProveedorController::class);
    Route::resource('categorias', CategoriaController::class);

});

require __DIR__.'/auth.php';
