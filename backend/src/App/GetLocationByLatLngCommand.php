<?php

namespace App;

readonly class GetLocationByLatLngCommand
{
    public function __construct(
        public float $lat,
        public float $lng,
    ) {
    }
}
