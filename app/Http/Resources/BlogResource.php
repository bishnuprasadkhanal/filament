<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class BlogResource extends JsonResource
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
            'status' => $this->status,
            'custom_fields' => $this->custom_fields,
            'short_description' => $this->short_description,
            'category' => $this->category ? $this->category->name : null,
            'user' => $this->user ? $this->user->name : null,
            'image' => $this->getFirstMediaUrl('images') ?: null,
        ];
    }
}
