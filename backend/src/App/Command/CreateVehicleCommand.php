<?php

namespace App\Command;

readonly class CreateVehicleCommand
{
    public function __construct(
        public string $immat,
    ) {
    }
}
