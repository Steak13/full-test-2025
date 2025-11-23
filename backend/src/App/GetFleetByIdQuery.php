<?php

namespace App;

readonly class GetFleetByIdQuery
{
    public function __construct(
        public string $fleetId,
    ) {
    }
}
