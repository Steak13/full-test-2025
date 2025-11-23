<?php

namespace App;

readonly class GetVehicleByImmatQuery
{
    public function __construct(
        public string $immat,
    ) {
    }
}
