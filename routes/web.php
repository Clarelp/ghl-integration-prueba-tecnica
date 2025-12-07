<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// Ruta principal redirige a usuarios
Route::get('/', function () {
    return redirect()->route('users.index');
});

// Rutas CRUD para usuarios
Route::resource('users', UserController::class);

// Ruta para sincronización manual con GHL
Route::get('/users/{user}/sync-ghl', [UserController::class, 'syncWithGHL'])
    ->name('users.sync-ghl');