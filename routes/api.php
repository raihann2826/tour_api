<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\PackageController;
use App\Http\Controllers\Api\FavoriteController;
use App\Http\Controllers\Api\BookingController;

/*
|--------------------------------------------------------------------------
| Public (tanpa token)
|--------------------------------------------------------------------------
*/
Route::post('/auth/register', [AuthController::class,'register']);
Route::post('/auth/login', [AuthController::class,'login']);

Route::get('/packages', [PackageController::class,'index']);
Route::get('/packages/{id}', [PackageController::class,'show']);

/*
|--------------------------------------------------------------------------
| Protected (wajib token Sanctum)
|--------------------------------------------------------------------------
*/
Route::middleware('auth:sanctum')->group(function () {

    // auth
    Route::get('/me', [AuthController::class,'me']);
    Route::post('/logout', [AuthController::class,'logout']);

    // favorites
    Route::get('/favorites', [FavoriteController::class,'index']);
    Route::post('/favorites/{packageId}/toggle', [FavoriteController::class,'toggle']);

    // bookings
    Route::get('/bookings', [BookingController::class,'index']);
    Route::get('/bookings/{id}', [BookingController::class,'show']);            // ✅ tambah (detail booking)
    Route::post('/bookings', [BookingController::class,'store']);
    Route::patch('/bookings/{id}/cancel', [BookingController::class,'cancel']);
    Route::delete('/bookings/{id}', [BookingController::class,'destroy']);      // ✅ tambah (hapus booking)
    Route::post('/bookings/{id}/participants', [BookingController::class,'saveParticipants']);

    // ✅ PACKAGES CRUD (tambah/edit/hapus) - biasanya admin/dosen minta CRUD lengkap
    Route::post('/packages', [PackageController::class,'store']);               // ✅ tambah
    Route::put('/packages/{id}', [PackageController::class,'update']);          // ✅ edit (PUT)
    Route::patch('/packages/{id}', [PackageController::class,'update']);        // ✅ edit (PATCH) biar fleksibel
    Route::delete('/packages/{id}', [PackageController::class,'destroy']);      // ✅ hapus
});
