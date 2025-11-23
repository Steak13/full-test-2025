<?php

namespace App;

readonly class CreateVehicleCommand
{
    public function __construct(
        public string $immat,
    ) {
    }
}
