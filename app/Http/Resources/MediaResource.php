<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class MediaResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'type' => $this->type,
            'synopsis' => $this->synopsis,
            'genres' => $this->genres ?? [],
            'episodes' => $this->episodes,
            'score' => $this->score,
            'aura' => $this->aura,
            'image_url' => $this->image_url,
            'external_url' => $this->external_url,
            'users' => UserSummaryResource::collection($this->whenLoaded('users')),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
