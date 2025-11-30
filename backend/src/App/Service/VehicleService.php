<?php

namespace App\Service;

use App\Command\CreateVehicleCommand;
use App\Command\Handler\CreateVehicleHandler;
use App\Query\GetVehicleByImmatQuery;
use App\Query\Handler\GetVehicleByImmatHandler;
use Domain\Vehicle;

readonly class VehicleService
{
    public function __construct(
        private GetVehicleByImmatHandler $getVehicleByImmatHandler,
        private CreateVehicleHandler $createVehicleHandler,
    ) {
    }

    public function getOrCreateVehicle(string $immat): Vehicle
    {
        $query = new GetVehicleByImmatQuery($immat);
        $vehicle = $this->getVehicleByImmatHandler->handle($query);
        if (null === $vehicle) {
            $command = new CreateVehicleCommand($immat);
            $this->createVehicleHandler->handle($command);
            $query = new GetVehicleByImmatQuery($immat);
            $vehicle = $this->getVehicleByImmatHandler->handle($query);
        }

        return $vehicle;
    }
}
