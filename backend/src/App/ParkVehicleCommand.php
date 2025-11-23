<?php

namespace App;

use Domain\Location;
use Domain\Vehicle;

readonly class ParkVehicleCommand
{
    public function __construct(
        public Vehicle $vehicle,
        public Location $location,
    ) {
    }
}
