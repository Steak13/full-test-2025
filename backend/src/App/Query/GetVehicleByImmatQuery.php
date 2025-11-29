<?php

namespace App\Query;

readonly class GetVehicleByImmatQuery
{
    public function __construct(
        public string $immat,
    ) {
    }
}
