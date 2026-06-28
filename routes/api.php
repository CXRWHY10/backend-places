<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;


Route::post('/registro', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);


Route::middleware('auth:sanctum')->group(function () {
    

    Route::get('/perfil', function (Request $request) {
        return response()->json([
            'mensaje' => 'Bienvenido a tu perfil privado',
            'datos_usuario' => $request->user()
        ]);
    });

});