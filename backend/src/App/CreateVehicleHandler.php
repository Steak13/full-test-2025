<?php

namespace App;

use Domain\Vehicle;
use Infra\VehicleRepository;

readonly class CreateVehicleHandler
{
    public function __construct(
        private VehicleRepository $vehicleRepository,
    ) {
    }

    public function handle(CreateVehicleCommand $command): void
    {
        $vehicle = new Vehicle($command->immat);
        $this->vehicleRepository->save($vehicle);
    }
}
