<?php

namespace App;

use Domain\Fleet;
use Infra\FleetRepository;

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
