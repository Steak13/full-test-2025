<?php

namespace Infra\Repositories;

use Domain\Vehicle;

class VehicleRepository
{
    /** @var Vehicle[] $vehicles */
    private array $vehicles = [];

    public function save(Vehicle $vehicle): void
    {
        $this->vehicles[$vehicle->immat] = $vehicle;
    }

    public function getByImmat(string $immat): ?Vehicle
    {
        return $this->vehicles[$immat] ?? null;
    }
}
