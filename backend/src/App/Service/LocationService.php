<?php

namespace App\Service;

use App\Command\CreateLocationCommand;
use App\Command\Handler\CreateLocationHandler;
use App\Query\GetLocationByLatLngQuery;
use App\Query\Handler\GetLocationByLatLngHandler;
use Domain\Location;

readonly class LocationService
{
    public function __construct(
        private GetLocationByLatLngHandler $getLocationByLatLngHandler,
        private CreateLocationHandler $createLocationHandler,
    ) {
    }

    public function getOrCreateLocation(float $lat, float $lng): Location
    {
        $query = new GetLocationByLatLngQuery($lat, $lng);
        $location = $this->getLocationByLatLngHandler->handle($query);
        if (null === $location) {
            $command = new CreateLocationCommand($lat, $lng);
            $this->createLocationHandler->handle($command);
            $query = new GetLocationByLatLngQuery($lat, $lng);
            $location = $this->getLocationByLatLngHandler->handle($query);
        }

        return $location;
    }
}
