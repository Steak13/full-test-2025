<?php

namespace App\Service;

use App\Query\GetFleetByIdQuery;
use App\Query\Handler\GetFleetByIdHandler;
use Domain\Fleet;

readonly class FleetService
{
    public function __construct(
        private GetFleetByIdHandler $getFleetByIdHandler,
    ) {
    }

    public function getFleet(mixed $fleetId): Fleet
    {
        $query = new GetFleetByIdQuery($fleetId);
        $fleet = $this->getFleetByIdHandler->handle($query);
        if (null === $fleet) {
            throw new \RuntimeException("Fleet with id $fleetId does not exist");
        }

        return $fleet;
    }
}
