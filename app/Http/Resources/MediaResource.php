<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class MediaResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'       => $this->id,
            'title'    => $this->title,
            'category' => $this->category,
            'genres'   => $this->genres,
            'rating'   => $this->rating,
            'synopsis' => $this->synopsis,
            'length'   => $this->total_units . ' ' . $this->getUnitLabel(),
            'action'   => $this->getActionLabel(),
            'creator'  => $this->creator,
            // hanya muncul jika relasi dimuat (with / load / withCount)
            'collectors_count' => $this->whenCounted('users'),
            'users'            => UserResource::collection($this->whenLoaded('users')),
        ];
    }
}
