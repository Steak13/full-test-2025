<?php

namespace Tests\Behat;

use Behat\Behat\Context\Context;
use Behat\Step\Given;
use Behat\Step\Then;
use Behat\Step\When;
use Domain\Fleet;
use PHPUnit\Framework\Assert;
use Domain\Vehicle;

class FeatureContext implements Context
{
    private Fleet $fleet;
    private Vehicle $vehicle;

    #[Given('my fleet')]
    public function myFleet(): void
    {
        $this->fleet = new Fleet("1", []);
    }

    #[Given('a vehicle')]
    public function aVehicle(): void
    {
        $this->vehicle = new Vehicle("AA-123-BB");
    }

    #[When('I register this vehicle into my fleet')]
    public function iRegisterThisVehicleIntoMyFleet(): void
    {
        $this->fleet->registerVehicle($this->vehicle);
    }

    #[Then('this vehicle should be part of my vehicle fleet')]
    public function thisVehicleShouldBePartOfMyVehicleFleet(): void
    {
        Assert::assertNotNull($this->fleet);
        Assert::assertTrue($this->fleet->hasVehicle($this->vehicle));
    }
}
