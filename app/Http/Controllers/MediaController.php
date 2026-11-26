<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreMediaRequest;
use App\Http\Resources\MediaResource;
use App\Models\Media;
use Illuminate\Http\Request;

class MediaController extends Controller
{
    // GET /api/media?title=&category=&aura=&page=
    public function index(Request $request)
    {
        $media = Media::query()
            ->withCount('users')
            ->search($request->query('title'))
            ->category($request->query('category'))
            ->aura($request->query('aura'))
            ->orderBy('title')
            ->paginate(10)
            ->withQueryString();

        return MediaResource::collection($media);
    }

    // GET /api/media/{media}  (Route Model Binding: otomatis 404 jika tidak ada)
    public function show(Media $media)
    {
        $media->load('users');

        return new MediaResource($media);
    }

    // POST /api/media  -> 201
    public function store(StoreMediaRequest $request)
    {
        $media = Media::create($request->validated());

        return (new MediaResource($media))->response()->setStatusCode(201);
    }

    // PATCH /api/media/{media}  -> 200
    public function update(StoreMediaRequest $request, Media $media)
    {
        $media->update($request->validated());

        return new MediaResource($media);
    }

    // DELETE /api/media/{media}  -> 200
    public function destroy(Media $media)
    {
        $media->delete();

        return response()->json(['message' => 'Media berhasil dihapus']);
    }
}
