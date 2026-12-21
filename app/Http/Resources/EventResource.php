<?php

namespace App\Http\Resources;

use App\Models\Event;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin Event */
class EventResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->slug,
            'name' => $this->name,
            'category' => $this->category,
            'startsAt' => $this->starts_at->toIso8601String(),
            'location' => $this->location,
            'price' => $this->price,
            'description' => $this->description,
        ];
    }
}
