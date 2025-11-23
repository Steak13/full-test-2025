<?php

namespace Domain;

class Location
{
    public string $id;
    public function __construct(
        public float $lat,
        public float $lng,
    ) {
        $this->id = sprintf('%F_%F', $lat, $lng);
    }
}
