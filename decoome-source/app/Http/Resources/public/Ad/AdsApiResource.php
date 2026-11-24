<?php

namespace App\Http\Resources\public\Ad;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AdsApiResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'title' => $this->title,
            'slug' => $this->slug,
            'price' => $this->price,
            'description' => $this->description,
            'status' => $this->status,
            'id' => $this->id,
            'published_at' => $this->published_at,
            'city_name' => $this->city_name,
            'thumb' => $this->thumb,
            'likes_count' => $this->likes_count,
            'badges' => $this->badges,
        ];
    }
}