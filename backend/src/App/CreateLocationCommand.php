<?php

namespace App;

readonly class CreateLocationCommand
{
    public function __construct(
        public float $lat,
        public float $lng,
    ) {
    }
}
