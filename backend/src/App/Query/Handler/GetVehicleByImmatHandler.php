<?php

namespace App\Query\Handler;

use App\Query\GetVehicleByImmatQuery;
use Domain\Vehicle;
use Infra\Repositories\VehicleRepository;

readonly class GetVehicleByImmatHandler
{
    public function __construct(
        private VehicleRepository $vehicleRepository,
    ) {
    }

    public function handle(GetVehicleByImmatQuery $query): ?Vehicle
    {
        return $this->vehicleRepository->getByImmat($query->immat);
    }
}
