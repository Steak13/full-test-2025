<?php

namespace Tests\Behat;

use App\Command\CreateFleetCommand;
use App\Command\CreateLocationCommand;
use App\Command\CreateVehicleCommand;
use App\Command\Handler\CreateFleetHandler;
use App\Command\Handler\CreateLocationHandler;
use App\Command\Handler\CreateVehicleHandler;
use App\Command\Handler\ParkVehicleHandler;
use App\Command\Handler\RegisterVehicleHandler;
use App\Command\ParkVehicleCommand;
use App\Command\RegisterVehicleCommand;
use App\Query\GetFleetByIdQuery;
use App\Query\GetLocationByLatLngQuery;
use App\Query\GetVehicleByImmatQuery;
use App\Query\Handler\GetFleetByIdHandler;
use App\Query\Handler\GetLocationByLatLngHandler;
use App\Query\Handler\GetVehicleByImmatHandler;
use Behat\Behat\Context\Context;
use Behat\Step\Given;
use Behat\Step\Then;
use Behat\Step\When;
use Domain\Exception\VehicleAlreadyRegisteredException;
use Domain\Exception\VehicleParkedAtSameLocationException;
use Infra\Repositories\FleetRepository;
use Infra\Repositories\LocationRepository;
use Infra\Repositories\VehicleRepository;
use PHPUnit\Framework\Assert;

class FeatureContext implements Context
{
    private const string MY_FLEET_ID = '1';
    private const string ANOTHER_FLEET_ID = '2';
    private const string MY_VEHICLE_PLATE = 'AA-123-BB';
    private const float LOCATION_LAT = 1.234;
    private const float LOCATION_LNG = 5.678;
    private CreateFleetHandler $createFleetHandler;
    private CreateVehicleHandler $createVehicleHandler;
    private GetFleetByIdHandler $getFleetByIdHandler;
    private RegisterVehicleHandler $registerVehicleHandler;
    private GetVehicleByImmatHandler $getVehicleByImmatHandler;
    private CreateLocationHandler $createLocationHandler;
    private GetLocationByLatLngHandler $getLocationByLatLngHandler;
    private ParkVehicleHandler $parkVehicleHandler;

    public function __construct() {
        $fleetRepository = new FleetRepository();
        $vehicleRepository = new VehicleRepository();
        $locationRepository = new LocationRepository();
        $this->createFleetHandler = new CreateFleetHandler($fleetRepository);
        $this->getFleetByIdHandler = new GetFleetByIdHandler($fleetRepository);
        $this->createVehicleHandler = new CreateVehicleHandler($vehicleRepository);
        $this->getVehicleByImmatHandler = new GetVehicleByImmatHandler($vehicleRepository);
        $this->registerVehicleHandler = new RegisterVehicleHandler($fleetRepository);
        $this->createLocationHandler = new CreateLocationHandler($locationRepository);
        $this->getLocationByLatLngHandler = new GetLocationByLatLngHandler($locationRepository);
        $this->parkVehicleHandler = new ParkVehicleHandler($vehicleRepository);    }

    #[Given('my fleet')]
    public function myFleet(): void
    {
        $command = new CreateFleetCommand(self::MY_FLEET_ID, []);
        $this->createFleetHandler->handle($command);
    }

    #[Given('the fleet of another user')]
    public function anotherFleet(): void
    {
        $command = new CreateFleetCommand(self::ANOTHER_FLEET_ID, []);
        $this->createFleetHandler->handle($command);
    }

    #[Given('a vehicle')]
    public function aVehicle(): void
    {
        $command = new CreateVehicleCommand(self::MY_VEHICLE_PLATE);
        $this->createVehicleHandler->handle($command);
    }

    #[When('I register this vehicle into my fleet')]
    #[Given('I have registered this vehicle into my fleet')]
    public function iRegisterThisVehicleIntoMyFleet(): void
    {
        $fleet = $this->getFleetByIdHandler->handle(new GetFleetByIdQuery(self::MY_FLEET_ID));
        $vehicle = $this->getVehicleByImmatHandler->handle(new GetVehicleByImmatQuery(self::MY_VEHICLE_PLATE));
        $command = new RegisterVehicleCommand($fleet, $vehicle);
        $this->registerVehicleHandler->handle($command);
    }

    #[Given('this vehicle has been registered into the other user\'s fleet')]
    public function iRegisterThisVehicleIntoAnotherFleet(): void
    {
        $fleet = $this->getFleetByIdHandler->handle(new GetFleetByIdQuery(self::ANOTHER_FLEET_ID));
        $vehicle = $this->getVehicleByImmatHandler->handle(new GetVehicleByImmatQuery(self::MY_VEHICLE_PLATE));
        $command = new RegisterVehicleCommand($fleet, $vehicle);
        $this->registerVehicleHandler->handle($command);
    }

    #[Then('this vehicle should be part of my vehicle fleet')]
    public function thisVehicleShouldBePartOfMyVehicleFleet(): void
    {
        $fleet = $this->getFleetByIdHandler->handle(new GetFleetByIdQuery(self::MY_FLEET_ID));
        $vehicle = $this->getVehicleByImmatHandler->handle(new GetVehicleByImmatQuery(self::MY_VEHICLE_PLATE));
        Assert::assertNotNull($fleet);
        Assert::assertTrue($fleet->hasVehicle($vehicle));
    }

    #[When('I try to register this vehicle into my fleet')]
    #[Then('I should be informed this this vehicle has already been registered into my fleet')]
    public function iShouldBeInformedThatThisVehiculeHasAlreadyBeenRegisteredIntoMyFleet(): void
    {
        try {
            $this->iRegisterThisVehicleIntoMyFleet();
        } catch (VehicleAlreadyRegisteredException $e) {
            return;
        }
        Assert::fail('No exception thrown');
    }

    #[Given('a location')]
    public function aLocation(): void
    {
        $command = new CreateLocationCommand(self::LOCATION_LAT, self::LOCATION_LNG);
        $this->createLocationHandler->handle($command);
    }

    #[When('I park my vehicle at this location')]
    #[Given('my vehicle has been parked into this location')]
    public function iParkThisVehicleAtThisLocation(): void
    {
        $vehicle = $this->getVehicleByImmatHandler->handle(new GetVehicleByImmatQuery(self::MY_VEHICLE_PLATE));
        $location = $this->getLocationByLatLngHandler->handle(new GetLocationByLatLngQuery(self::LOCATION_LAT, self::LOCATION_LNG));
        $this->parkVehicleHandler->handle(new ParkVehicleCommand($vehicle, $location));
    }

    #[Then('the known location of my vehicle should verify this location')]
    public function theKnownLocationOfMyVehicleShouldVerifiyThisLocation(): void
    {
        $location = $this->getLocationByLatLngHandler->handle(new GetLocationByLatLngQuery(self::LOCATION_LAT, self::LOCATION_LNG));
        $vehicle = $this->getVehicleByImmatHandler->handle(new GetVehicleByImmatQuery(self::MY_VEHICLE_PLATE));
        Assert::assertNotNull($location);
        Assert::assertNotNull($vehicle);
        Assert::assertNotNull($vehicle->location);
        Assert::assertEquals($location, $vehicle->location);
    }

    #[When('I try to park my vehicle at this location')]
    #[Then('I should be informed that my vehicle is already parked at this location')]
    public function iPartThisVehicleAtThisLocation(): void
    {
        try {
            $this->iParkThisVehicleAtThisLocation();
        } catch (VehicleParkedAtSameLocationException $e) {
            return;
        }
        Assert::fail('No exception thrown');
    }
}
