<?php

namespace App\Http\Resources\Api;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AttendanceResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'project_id' => $this->project_id,
            'date' => optional($this->date)->toDateString(),
            'type' => $this->last_punch_type,
            'punch_status' => $this->punch_status,
            'check_in' => $this->punchPayload('check_in'),
            'check_out' => $this->check_out_at ? $this->punchPayload('check_out') : null,
            'worked_minutes' => $this->worked_minutes,
            'worked_time_label' => $this->worked_time_label,
            'project' => $this->whenLoaded('project', function () {
                return [
                    'id' => $this->project->id,
                    'name' => $this->project->name,
                    'code' => $this->project->code,
                ];
            }),
        ];
    }

    private function punchPayload(string $punch): array
    {
        $isOut = $punch === 'check_out';

        return [
            'at' => optional($isOut ? $this->check_out_at : $this->check_in_at)?->toIso8601String(),
            'selfie_url' => $isOut ? $this->check_out_selfie_url : $this->check_in_selfie_url,
            'latitude' => $isOut ? $this->check_out_latitude : $this->check_in_latitude,
            'longitude' => $isOut ? $this->check_out_longitude : $this->check_in_longitude,
            'map_url' => $isOut ? $this->check_out_map_url : $this->check_in_map_url,
        ];
    }
}
