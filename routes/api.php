<?php
 
 use Illuminate\Support\Facades\Route;
 use App\Http\Controllers\SupplierController;

Route::prefix('v1')->group(function () {
    Route::get('fornecedores', [SupplierController::class, 'index']);
    Route::get('fornecedor/{id}', [SupplierController::class, 'show']);
    Route::post('fornecedor', [SupplierController::class, 'create']);
    Route::patch('fornecedor/{id}', [SupplierController::class, 'update']);
    Route::delete('fornecedor/{id}', [SupplierController::class, 'delete']);
    Route::post('fornecedor/email', [SupplierController::class, 'sendEmail']);
});