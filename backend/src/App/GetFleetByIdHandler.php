<?php

namespace App;

use Domain\Fleet;
use Infra\FleetRepository;

readonly class GetFleetByIdHandler
{
    public function __construct(
        public FleetRepository $fleetRepository,
    ) {
    }

    public function handle(GetFleetByIdQuery $query): ?Fleet
    {
        return $this->fleetRepository->getById($query->fleetId);
    }
}
