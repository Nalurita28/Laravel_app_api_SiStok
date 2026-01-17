<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ProductController;
use Illuminate\Support\Facades\Route;

// 1. Endpoint Login (Public)
Route::post('/login', [AuthController::class, 'login']);

// Route Protected (Menggunakan Sanctum)
Route::middleware('auth:sanctum')->group(function () {
    
    // 2. Endpoint Dashboard Summary
    Route::get('/dashboard', [ProductController::class, 'dashboardSummary']);
    
    // 3. Endpoint Logout
    Route::post('/logout', [AuthController::class, 'logout']);

    // 4. Endpoint CRUD Products (Otomatis mencakup Get, Add, Update, Delete)
    // GET    /api/products          -> Menampilkan semua data (Get Data)
    // POST   /api/products          -> Menambah data baru (Add)
    // GET    /api/products/{id}     -> Menampilkan detail data
    // PUT    /api/products/{id}     -> Mengupdate data (Update)
    // DELETE /api/products/{id}     -> Menghapus data (Delete)
    Route::apiResource('products', ProductController::class);
});