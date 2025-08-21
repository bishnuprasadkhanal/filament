<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProjectResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->uuid,
            'name' => $this->name,
            'slug' => $this->slug,
            'description' => $this->description,
            'category' => $this->category ? $this->category->name : null,
            'user' => $this->user ? $this->user->name : null,
            'client' => $this->client ? $this->client->name : null,
            'status' => $this->status,
            'custom_fields' => $this->custom_fields,
            'thumbnail' => $this->getFirstMediaUrl('images') ?: null,
            'images' => $this->getMedia('gallery')->map(function ($file) {
                return [
                    'id' => $file->id,
                    'url' => $file->getUrl(),
                ];
            }),
        ];
    }
}
