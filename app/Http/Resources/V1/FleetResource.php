<?php

namespace App\Http\Resources\V1;

use App\Models\Fleet;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin Fleet */
class FleetResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'points' => $this->points,
            'author' => $this->user?->only('name'),
            'faction' => $this->faction?->only('id', 'name', 'img_url'),
            'fleet_list' => $this->fleetList?->only('id', 'name'),
            'commanders' => CommanderResource::collection($this->commanders),
            'ships' => ShipResource::collection($this->ships),
        ];
    }
}
