<?php

namespace App\Http\Resources\V1;

use App\Models\Armament;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin Armament */
class ArmamentResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'type' => $this->type,
            'placement' => $this->placement,
            'fire_arc' => $this->fire_arc,
            'range_speed' => $this->pivot->range_speed,
            'firepower' => $this->pivot->firepower,
            'misc' => $this->pivot->misc,
        ];
    }
}
