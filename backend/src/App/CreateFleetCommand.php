<?php

namespace App;

use Domain\Vehicle;

readonly class CreateFleetCommand
{
    public function __construct(
        public string $fleetId,
        /** @var Vehicle[] $vehicles */
        public array $vehicles,
    ) {
    }
}
