<?php

namespace App\Http\Controllers;

use App\Http\Resources\UserResource;
use App\Models\Media;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class UserController extends Controller
{
    public function index(): AnonymousResourceCollection
    {
        return UserResource::collection(User::with('collection')->orderBy('id')->get());
    }

    public function show(User $user): UserResource
    {
        return new UserResource($user->load('collection'));
    }

    public function addMedia(User $user, Media $media): JsonResponse
    {
        if ($user->collection()->where('media_id', $media->id)->exists()) {
            return response()->json([
                'message' => 'Media tersebut sudah ada di koleksi pengguna.',
            ], 409);
        }

        $user->collection()->attach($media->id);
        return response()->json([
            'message' => 'Media berhasil ditambahkan ke koleksi.',
            'data' => new UserResource($user->load('collection')),
        ], 201);
    }

    public function removeMedia(User $user, Media $media): JsonResponse
    {
        $detached = $user->collection()->detach($media->id);
        if ($detached === 0) {
            return response()->json(['message' => 'Media tidak ditemukan di koleksi pengguna.'], 404);
        }

        return response()->json([
            'message' => 'Media berhasil dihapus dari koleksi.',
            'data' => new UserResource($user->load('collection')),
        ]);
    }
}
