<?php

namespace App;

use Infra\VehicleRepository;

readonly class ParkVehicleHandler
{
    public function __construct(
        private VehicleRepository $vehicleRepository,
    ) {
    }

    public function handle(ParkVehicleCommand $command): void
    {
        $command->vehicle->parkToLocation($command->location);
        $this->vehicleRepository->save($command->vehicle);
    }
}
