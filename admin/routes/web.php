<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LocationController;
use App\Models\City;
use Illuminate\Http\Request;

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

include __DIR__.'/admin.php';
include __DIR__.'/super_admin.php';

Route::get('/', function () {
    return view('welcome');
});

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
Route::get('location/{city}',[LocationController::class,'locations']);

// 🔹 Nueva Ruta para el Autocompletado de Ciudades
Route::get('/cities/search', function (Request $request) {
    $query = $request->input('query');
    $cities = City::where('city', 'LIKE', "%{$query}%")->limit(10)->get();

    return response()->json($cities);
})->name('cities.search');
