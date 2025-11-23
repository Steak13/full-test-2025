<?php

namespace App;

use Domain\Fleet;
use Domain\Vehicle;

readonly class RegisterVehicleCommand
{
    public function __construct(
        public Fleet $fleet,
        public Vehicle $vehicle,
    ) {
    }
}
