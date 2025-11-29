<?php

namespace Infra\Repositories;

use Domain\Fleet;

class FleetRepository
{
    /** @var Fleet[] $fleet */
    private array $fleet = [];

    public function save(Fleet $fleet): void
    {
        $this->fleet[$fleet->id] = $fleet;
    }

    public function getById(string $id): ?Fleet
    {
        return $this->fleet[$id] ?? null;
    }
}
