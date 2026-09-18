<?php

namespace App\Http\Resources\Api;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProjectResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'code' => $this->code,
            'capacity_mw' => $this->capacity_mw !== null ? (float) $this->capacity_mw : null,
            'budget' => $this->budget !== null ? (float) $this->budget : null,
            'start_date' => optional($this->start_date)->toDateString(),
            'end_date' => optional($this->end_date)->toDateString(),
            'status' => $this->status,
            'status_label' => $this->statusLabel(),
            'description' => $this->description,
            'site' => $this->whenLoaded('site', function () {
                return [
                    'id' => $this->site->id,
                    'name' => $this->site->name,
                    'address' => $this->site->address,
                    'latitude' => $this->site->latitude !== null ? (float) $this->site->latitude : null,
                    'longitude' => $this->site->longitude !== null ? (float) $this->site->longitude : null,
                    'client' => $this->site->relationLoaded('client') && $this->site->client ? [
                        'id' => $this->site->client->id,
                        'name' => $this->site->client->name,
                    ] : null,
                ];
            }),
        ];
    }
}
