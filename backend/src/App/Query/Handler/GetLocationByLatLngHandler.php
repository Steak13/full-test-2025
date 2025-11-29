<?php

namespace App\Query\Handler;

use App\Query\GetLocationByLatLngQuery;
use Domain\Location;
use Infra\Repositories\LocationRepository;

readonly class GetLocationByLatLngHandler
{
    public function __construct(
        private LocationRepository $locationRepository,
    ) {
    }

    public function handle(GetLocationByLatLngQuery $command): ?Location
    {
        return $this->locationRepository->getByLatAndLng($command->lat, $command->lng);
    }
}
