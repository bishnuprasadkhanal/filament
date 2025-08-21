<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TeamMemberResource extends JsonResource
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
            'position' => $this->position,
            'bio' => $this->bio,
            'email' => $this->email,
            'social_links' => $this->social_links,
            'specialties' => $this->specialties,
            'hierarchy_order' => $this->hierarchy_order,
            'status' => $this->status,
            // 'custom_fields' => $this->custom_fields,
            'image' => $this->getFirstMediaUrl('images') ?: null,
        ];
    }
}
