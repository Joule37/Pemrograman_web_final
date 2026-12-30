<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\MediaController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

// Endpoint autentikasi publik.
Route::prefix('auth')->group(function () {
    Route::post('register', [AuthController::class, 'register']);
    Route::post('login', [AuthController::class, 'login']);

    Route::middleware('auth:api')->group(function () {
        Route::get('me', [AuthController::class, 'me']);
        Route::post('logout', [AuthController::class, 'logout']);
    });
});

// Daftar dan detail media boleh dilihat publik.
Route::get('media', [MediaController::class, 'index']);
Route::get('media/{medium}', [MediaController::class, 'show']);

// Creator Studio: semua operasi perubahan media hanya untuk creator.
Route::middleware(['auth:api', 'role:creator'])->prefix('creator')->group(function () {
    Route::apiResource('media', MediaController::class)->only(['store', 'update', 'destroy']);
});

// Koleksi pribadi memerlukan login dan hanya dapat diubah oleh pemilik akun.
Route::middleware('auth:api')->group(function () {
    Route::get('users/me/collection', function () {
        return response()->json([
            'user' => auth('api')->user()->load('collection'),
        ]);
    });

    Route::post('my-collection/{media}', function (\App\Models\Media $media) {
        $user = auth('api')->user();
        if ($user->collection()->whereKey($media->id)->exists()) {
            return response()->json(['message' => 'Media sudah ada di koleksi.'], 409);
        }
        $user->collection()->attach($media->id);
        return response()->json(['message' => 'Media ditambahkan ke koleksi.', 'data' => $user->load('collection')], 201);
    });

    Route::delete('my-collection/{media}', function (\App\Models\Media $media) {
        $user = auth('api')->user();
        if ($user->collection()->detach($media->id) === 0) {
            return response()->json(['message' => 'Media tidak ditemukan di koleksi.'], 404);
        }
        return response()->json(['message' => 'Media dihapus dari koleksi.', 'data' => $user->load('collection')]);
    });
});
