<?php

namespace App;

use Domain\Location;
use Infra\LocationRepository;

readonly class GetLocationByLatLngHandler
{
    public function __construct(
        private LocationRepository $locationRepository,
    ) {
    }

    public function handle(GetLocationByLatLngCommand $command): ?Location
    {
        return $this->locationRepository->getByLatAndLng($command->lat, $command->lng);
    }
}
