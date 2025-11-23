<?php

namespace App;

use Domain\Vehicle;
use Infra\VehicleRepository;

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
