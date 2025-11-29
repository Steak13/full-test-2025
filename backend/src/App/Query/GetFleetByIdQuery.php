<?php

namespace App\Query;

readonly class GetFleetByIdQuery
{
    public function __construct(
        public string $fleetId,
    ) {
    }
}
