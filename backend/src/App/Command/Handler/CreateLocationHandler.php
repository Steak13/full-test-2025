<?php

namespace App\Command\Handler;

use App\Command\CreateLocationCommand;
use Domain\Location;
use Infra\Repositories\LocationRepository;

readonly class CreateLocationHandler
{
    public function __construct(
        private LocationRepository $locationRepository,
    ) {
    }

    public function handle(CreateLocationCommand $command): void
    {
        $location = new Location($command->lat, $command->lng);
        $this->locationRepository->save($location);
    }
}
