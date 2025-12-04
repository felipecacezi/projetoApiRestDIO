<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SupplierController;

Route::fallback(function () {
    return response()->json(['message' => 'Rota não encontrada.'], 404);    
});