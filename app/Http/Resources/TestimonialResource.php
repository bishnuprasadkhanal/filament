<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TestimonialResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id'             => $this->uuid,
            'name'           => $this->name,
            'message'        => $this->message,
            'rating'         => $this->rating,
            'status'         => $this->status,
            'submitted_date' => $this->submitted_date,
            'position'       => $this->custom_fields['position'] ?? null,
            'company'        => $this->custom_fields['company'] ?? null,
            'image'          => $this->getFirstMediaUrl('images') ?: null,

        ];
    }
}
