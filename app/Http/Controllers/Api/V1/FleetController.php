<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\V1\FleetResource;
use App\Models\Fleet;
use App\Models\Refit;
use App\Services\FleetBuilderService;

class FleetController extends Controller
{
    public function __construct(private FleetBuilderService $fleetBuilderService)
    {
    }

    public function show(Fleet $fleet): FleetResource
    {
        $fleet->load('faction', 'fleetList', 'user:id,name');

        $ships = $this->fleetBuilderService
            ->loadAndPrepareShips($fleet->ships(), applyOrder: true, readonly: true)
            ->sortBy('order')->values();

        // Readonly preparation applies armament and rule changes but skips the refit list.
        $refits = Refit::query()
            ->join('ship_refit', 'ship_refit.refit_id', '=', 'refits.id')
            ->join('applied_refits', 'applied_refits.ship_refit_id', '=', 'ship_refit.id')
            ->whereIn('applied_refits.fleet_ship_id', $ships->pluck('pivot.id'))
            ->get(['refits.*', 'ship_refit.points', 'applied_refits.ship_refit_id', 'applied_refits.fleet_ship_id'])
            ->groupBy('fleet_ship_id');

        foreach ($ships as $ship) {
            $ship->setRelation('appliedRefits', $refits->get($ship->pivot->id, collect()));
        }

        $commanders = $fleet->commanders()
            ->withPivot('id', 'fleet_ship_id', 'points', 'rolls')
            ->get();

        $fleet->setRelation('ships', $ships);
        $fleet->setRelation('commanders', $commanders);

        return new FleetResource($fleet);
    }
}
