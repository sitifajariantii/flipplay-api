<?php

namespace App\Http\Controllers;

use App\Http\Requests\AddToCollectionRequest;
use App\Http\Resources\MediaResource;
use App\Http\Resources\UserResource;
use App\Models\Media;
use App\Models\User;

class UserController extends Controller
{
    // GET /api/users
    public function index()
    {
        return UserResource::collection(User::withCount('media')->paginate(10));
    }

    // GET /api/users/{user}  -> user beserta koleksinya (eager loading)
    public function show(User $user)
    {
        $user->load('media')->loadCount('media');

        return new UserResource($user);
    }

    // GET /api/users/{user}/collection
    public function collection(User $user)
    {
        return MediaResource::collection($user->media()->orderBy('title')->get());
    }

    // POST /api/users/{user}/collection   body: { "media_id": 1 }
    // Custom action: menambah relasi (attach) + cek duplikat 409
    public function addToCollection(AddToCollectionRequest $request, User $user)
    {
        $mediaId = $request->validated('media_id');

        if ($user->media()->wherePivot('media_id', $mediaId)->exists()) {
            return response()->json(['message' => 'Media sudah ada di koleksi'], 409);
        }

        $user->media()->attach($mediaId);

        return (new MediaResource(Media::findOrFail($mediaId)))
            ->additional(['message' => 'Media berhasil ditambahkan ke koleksi'])
            ->response()
            ->setStatusCode(201);
    }

    // DELETE /api/users/{user}/collection/{media}
    // Custom action: menghapus relasi (detach)
    public function removeFromCollection(User $user, Media $media)
    {
        if (!$user->media()->wherePivot('media_id', $media->id)->exists()) {
            return response()->json(['message' => 'Media tidak ada di koleksi pengguna'], 404);
        }

        $user->media()->detach($media->id);

        return response()->json(['message' => 'Media berhasil dihapus dari koleksi']);
    }
}
