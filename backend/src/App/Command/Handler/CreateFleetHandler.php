<?php

namespace App\Command\Handler;

use App\Command\CreateFleetCommand;
use Domain\Fleet;
use Infra\Repositories\FleetRepository;

readonly class CreateFleetHandler
{
    public function __construct(
        private FleetRepository $fleetRepository,
    ) {
    }

    public function handle(CreateFleetCommand $command): void
    {
        $fleet = new Fleet($command->fleetId, $command->vehicles);
        $this->fleetRepository->save($fleet);
    }
}
