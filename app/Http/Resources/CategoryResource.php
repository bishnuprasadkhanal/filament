<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CategoryResource extends JsonResource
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
            'parent_id' => $this->parent ? ["id" => $this->parent->uuid, "name" => $this->parent->name] : null,
            'children' => $this->children ? $this->children->map(function ($child) {
                return [
                    'id' => $child->uuid,
                    'name' => $child->name,
                    'slug' => $child->slug,
                    'description' => $child->description,
                    'status' => $child->status,
                ];
            }) : null,
            'image' => $this->getFirstMediaUrl('images') ?: null,
        ];
    }
}
