<?php

namespace Tests\Behat;

use App\CreateFleetCommand;
use App\CreateFleetHandler;
use App\CreateVehicleCommand;
use App\CreateVehicleHandler;
use App\GetFleetByIdHandler;
use App\GetFleetByIdQuery;
use App\GetVehicleByImmatHandler;
use App\GetVehicleByImmatQuery;
use App\RegisterVehicleCommand;
use App\RegisterVehicleHandler;
use Behat\Behat\Context\Context;
use Behat\Step\Given;
use Behat\Step\Then;
use Behat\Step\When;
use Domain\Exception\VehicleAlreadyRegisteredException;
use Infra\FleetRepository;
use Infra\VehicleRepository;
use PHPUnit\Framework\Assert;

class FeatureContext implements Context
{
    private const MY_FLEET_ID = '1';
    private const ANOTHER_FLEET_ID = '2';
    private const MY_VEHICLE_PLATE = 'AA-123-BB';
    private FleetRepository $fleetRepository;
    private VehicleRepository $vehicleRepository;
    private CreateFleetHandler $createFleetHandler;
    private CreateVehicleHandler $createVehicleHandler;
    private GetFleetByIdHandler $getFleetByIdHandler;
    private RegisterVehicleHandler $registerVehicleHandler;
    private GetVehicleByImmatHandler $getVehicleByImmatHandler;

    public function __construct() {
        $this->fleetRepository = new FleetRepository();
        $this->vehicleRepository = new VehicleRepository();
        $this->createFleetHandler = new CreateFleetHandler($this->fleetRepository);
        $this->getFleetByIdHandler = new GetFleetByIdHandler($this->fleetRepository);
        $this->createVehicleHandler = new CreateVehicleHandler($this->vehicleRepository);
        $this->getVehicleByImmatHandler = new GetVehicleByImmatHandler($this->vehicleRepository);
        $this->registerVehicleHandler = new RegisterVehicleHandler($this->fleetRepository);
    }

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
}
