<?php

namespace App\Http\Resources\V1;

use App\Models\Ship;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin Ship */
class ShipResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        // The pivot represents this particular ship in the fleet.
        $entry = $this->pivot;

        return [
            'fleet_ship_id' => $entry->id,
            'ship_id' => $this->id,
            'faction_id' => $this->faction_id,
            'name' => $entry->name,
            'class' => $this->class,
            'type' => $this->type,
            'img_url' => $this->img_url,
            'squadron_counter' => $entry->squadron_counter,
            'unit_points' => $entry->points,
            'points' => $entry->squadron_points ?? $entry->points,
            'leadership' => $entry->leadership,
            'stats' => [
                'hitpoints' => $this->hitpoints,
                'speed' => $entry->speed ?? $this->speed,
                'turns' => $entry->turns ?? $this->turns,
                'shields' => $entry->shields ?? $this->shields,
                'armour' => $entry->armour ?? $this->armour,
                'turrets' => $entry->turrets ?? $this->turrets,
            ],
            'armaments' => ArmamentResource::collection($this->armaments),
            'special_rules' => $this->rules->map->only('name', 'text', 'text_long')->values(),
            'applied_refits' => $this->appliedRefits->map->only(
                'id', 'ship_refit_id', 'name', 'text', 'text_long', 'points'
            )->values(),
        ];
    }
}
