<?php

namespace App\Query\Handler;

use App\Query\GetFleetByIdQuery;
use Domain\Fleet;
use Infra\Repositories\FleetRepository;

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
