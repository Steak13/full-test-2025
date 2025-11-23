<?php

namespace Domain;

use Domain\Exception\VehicleParkedAtSameLocationException;

class Vehicle
{
    public function __construct(
        public string $immat,
        public ?Location $location = null,
    ) {
    }
    public function parkToLocation(Location $location): void
    {
        if ($this->location !== null && $this->location === $location) {
            throw new VehicleParkedAtSameLocationException();
        }
        $this->location = $location;
    }
}
