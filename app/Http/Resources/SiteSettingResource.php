<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class SiteSettingResource extends JsonResource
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
            'company_name' => $this->company_name,
            'email' => $this->email,
            'phone' => $this->phone,
            'location' => $this->location,
            'map' => $this->map,
            'social_links' => $this->social_links,
            'favicon' => $this->getFirstMediaUrl('favicon') ?: null,
            'logo' => $this->getFirstMediaUrl('logo') ?: null,
        ];
    }
}
