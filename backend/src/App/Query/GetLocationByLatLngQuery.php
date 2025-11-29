<?php

namespace App\Query;

readonly class GetLocationByLatLngQuery
{
    public function __construct(
        public float $lat,
        public float $lng,
    ) {
    }
}
