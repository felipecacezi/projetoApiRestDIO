<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SupplierController;

Route::get('/api/v1/fornecedores', [SupplierController::class, 'index']);


Route::fallback(function () {
    return response()->json(['message' => 'Rota não encontrada.'], 404);    
});