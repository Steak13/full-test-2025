<?php

namespace Domain\Exception;

class VehicleParkedAtSameLocationException extends \DomainException
{
    public function __construct()
    {
        parent::__construct('Vehicle already parked at this location');
    }
}
