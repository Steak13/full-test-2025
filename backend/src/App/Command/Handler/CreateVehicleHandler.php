<?php

namespace App\Command\Handler;

use App\Command\CreateVehicleCommand;
use Domain\Vehicle;
use Infra\Repositories\VehicleRepository;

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
