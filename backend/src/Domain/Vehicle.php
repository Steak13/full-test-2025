<?php

namespace Domain;

class Vehicle
{
    public function __construct(
        public string $immat,
        public ?Location $location = null,
    ) {
    }
    public function parkToLocation(Location $location): void
    {
        $this->location = $location;
    }
}
