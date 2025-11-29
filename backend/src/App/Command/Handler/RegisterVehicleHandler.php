<?php

namespace App\Command\Handler;

use App\Command\RegisterVehicleCommand;
use Infra\Repositories\FleetRepository;

readonly class RegisterVehicleHandler
{
    public function __construct(
        private FleetRepository $fleetRepository,
    ) {
    }

    public function handle(RegisterVehicleCommand $command): void
    {
        $fleet = $command->fleet;
        $vehicle = $command->vehicle;
        $fleet->registerVehicle($vehicle);
        $this->fleetRepository->save($fleet);
    }
}
