<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class GalleryResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $data = [
            'id' => $this->uuid,
            'name' => $this->name,
            'slug' => $this->slug,
            'description' => $this->description,
            'status' => $this->status,
            'custom_fields' => $this->custom_fields,
            'thumbnail' => $this->getFirstMediaUrl('images') ?: null,
            'images' => $this->getMedia('gallery')->map(function ($file) {
                return [
                    'id' => $file->uuid,
                    'url' => $file->getUrl(),
                ];
            }),
        ];

        if (request()->routeIs('api.galleries.show')) {
            $data['children'] = $this->children()->get()->map(function ($item) {
                return [
                    'id' => $item->uuid,
                    'name' => $item->name,
                    'slug' => $item->slug,
                    'description' => $item->description,
                    'status' => $item->status,
                    'thumbnail' => $item->getFirstMediaUrl('images') ?: null,
                    'images' => $item->getMedia('gallery')->map(function ($item) {
                        return [
                            'id' => $item->uuid,
                            'url' => $item->getUrl(),
                        ];
                    }),
                ];
            });
        }
        return $data;
    }
}
