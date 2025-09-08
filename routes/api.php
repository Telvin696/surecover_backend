<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\QuotationController;
use Illuminate\Http\Request;


// ================== AUTH ==================
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// ================== PUBLIC ==================
Route::get('/services', [ServiceController::class, 'index']);
Route::post('/services', [ServiceController::class, 'store']);

// ================== PROTECTED (require Sanctum) ==================
Route::middleware('auth:sanctum')->group(function () {
   Route::post('/quotations', [QuotationController::class, 'store']);
   Route::get('/my-quotations', [QuotationController::class, 'myQuotations']);
   Route::get('/quotations', [QuotationController::class, 'index']); // admin only
   Route::patch('/quotations/{id}/status', [QuotationController::class, 'updateStatus']); // admin only

    Route::post('/logout', [AuthController::class, 'logout']);

    Route::get('/check-auth', function (Request $request) {
        return response()->json([
            'message' => 'Authenticated ✅',
            'user' => $request->user()
        ]);
    });
});
