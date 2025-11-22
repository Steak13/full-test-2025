<?php

namespace Domain;

class Fleet
{
    public function __construct(
        public string $id,
        /** @var Vehicle[] $vehicles */
        public array $vehicles,
    ) {
    }

    public function registerVehicle(Vehicle $vehicle): void
    {
        $this->vehicles[] = $vehicle;
    }

    public function hasVehicle(Vehicle $vehicle): bool
    {
        return in_array(
            $vehicle,
            $this->vehicles,
            true
        );
    }
}
