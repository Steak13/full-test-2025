<?php

namespace Domain;

use Domain\Exception\VehicleAlreadyRegisteredException;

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
        if ($this->hasVehicle($vehicle)) {
            throw new VehicleAlreadyRegisteredException();
        }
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
