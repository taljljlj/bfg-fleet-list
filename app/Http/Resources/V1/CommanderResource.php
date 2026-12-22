<?php

namespace App\Http\Resources\V1;

use App\Models\Commander;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin Commander */
class CommanderResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'name' => $this->name,
            'leadership' => $this->leadership,
            'points' => $this->pivot->points,
            'rerolls' => $this->pivot->rolls ?? $this->rolls,
            'fleet_ship_id' => $this->pivot->fleet_ship_id,
        ];
    }
}
