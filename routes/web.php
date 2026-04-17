<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UsuariosController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\GorraController;
use App\Http\Controllers\PedidoController;


Route::get('/', function () {
    return view('welcome');
});

Route::get('/registro', [
    AuthController::class, 'registerForm'
])->name('registro');

//Ruta para manejar el registro del usuario
Route::post('/registro', [
    AuthController::class, 'register'
])->name('registro.store');

// Ruta para el formulario de inicio de sesión
Route::get('/acceso',[
    AuthController::class, 'loginForm'
])->name('acceso');

//Ruta para verificar el inicio de sesión
Route::post('/acceso',[
    AuthController::class, 'login'
])->name('acceso.store');

//Ruta para cerrar sesión
Route::post('/cerrar', [
    AuthController::class, 'logout'
])->name('cerrar');

Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/admin-dashboard',[
        AuthController::class, 'adminDashboard'
     ])->name('admin-dashboard');
});

Route::middleware(['auth'])->group(function () {
    Route::resource('usuarios', UsuariosController::class); 
    
    Route::post('/usuarios/{id}/notificar', [UsuariosController::class, 'enviarNotificacion'])->name('usuarios.notificar');
});

Route::get('/home', [HomeController::class, 'index'])->middleware('auth')->name('home');

Route::resource('gorras', GorraController::class)->middleware('auth');

Route::resource('pedidos', PedidoController::class)->middleware('auth');