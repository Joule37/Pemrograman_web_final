<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreMediaRequest;
use App\Http\Requests\UpdateMediaRequest;
use App\Http\Resources\MediaResource;
use App\Models\Media;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Storage;

class MediaController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        $query = Media::query()->with('users');

        if ($request->filled('search')) {
            $query->where('title', 'like', '%'.$request->string('search')->toString().'%');
        }
        if ($request->filled('type')) {
            $query->where('type', $request->string('type')->toString());
        }
        if ($request->filled('aura') && $request->input('aura') !== 'all') {
            $query->where('aura', $request->string('aura')->toString());
        }
        if ($request->filled('genre')) {
            $query->whereJsonContains('genres', $request->string('genre')->toString());
        }

        return MediaResource::collection($query->latest()->paginate(12)->withQueryString());
    }

    public function store(StoreMediaRequest $request): MediaResource
    {
        $data = $request->validated();
        unset($data['thumbnail']);

        if ($request->hasFile('thumbnail')) {
            $path = $request->file('thumbnail')->store('thumbnails', 'public');
            $data['image_url'] = Storage::disk('public')->url($path);
        }

        $media = Media::create($data);
        return (new MediaResource($media->load('users')))->response()->setStatusCode(201);
    }

    public function show(Media $medium): MediaResource
    {
        return new MediaResource($medium->load('users'));
    }

    public function update(UpdateMediaRequest $request, Media $medium): MediaResource
    {
        $data = $request->validated();
        unset($data['thumbnail']);

        if ($request->hasFile('thumbnail')) {
            if ($medium->image_url && str_contains($medium->image_url, '/storage/')) {
                $oldPath = substr($medium->image_url, strpos($medium->image_url, '/storage/') + 9);
                Storage::disk('public')->delete($oldPath);
            }
            $path = $request->file('thumbnail')->store('thumbnails', 'public');
            $data['image_url'] = Storage::disk('public')->url($path);
        }

        $medium->update($data);
        return new MediaResource($medium->fresh()->load('users'));
    }

    public function destroy(Media $medium): Response
    {
        if ($medium->image_url && str_contains($medium->image_url, '/storage/')) {
            $oldPath = substr($medium->image_url, strpos($medium->image_url, '/storage/') + 9);
            Storage::disk('public')->delete($oldPath);
        }

        $medium->users()->detach();
        $medium->delete();
        return response()->noContent();
    }
}
