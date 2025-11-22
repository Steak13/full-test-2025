<?php

namespace Tests\Behat;

use Behat\Behat\Context\Context;
use Behat\Step\Given;
use Behat\Step\Then;
use Behat\Step\When;
use Domain\Exception\VehicleAlreadyRegisteredException;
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
    #[Given('I have registered this vehicle into my fleet')]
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

    #[When('I try to register this vehicle into my fleet')]
    #[Then('I should be informed this this vehicle has already been registered into my fleet')]
    public function iShouldBeInformedThatThisVehiculeHasAlreadyBeenRegisteredIntoMyFleet(): void
    {
        try {
            $this->fleet->registerVehicle($this->vehicle);
        } catch (VehicleAlreadyRegisteredException $e) {
            Assert::assertEquals('Vehicle already registered', $e->getMessage());
        }
    }
}
