<?php

namespace Infra\Repositories;

use Domain\Location;

class LocationRepository
{
    /** @var Location[] $locations */
    private array $locations = [];

    public function save(Location $location): void
    {
        $key = $this->generateUniqueKey($location->lat, $location->lng);
        $this->locations[$key] = $location;
    }

    public function getByLatAndLng(float $lat, float $lng): ?Location
    {
        return $this->locations[$this->generateUniqueKey($lat, $lng)] ?? null;
    }

    private function generateUniqueKey(float $lat, float $lng): string
    {
        return sprintf('%F_%F', $lat, $lng);
    }
}
