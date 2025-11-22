<?php

namespace Domain\Exception;

class VehicleAlreadyRegisteredException extends \DomainException
{
    public function __construct()
    {
        parent::__construct('Vehicle already registered');
    }
}
