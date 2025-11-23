<?php

namespace Domain;

readonly class Location
{
    public function __construct(
        public float $lat,
        public float $lng,
    ) {
    }
}
