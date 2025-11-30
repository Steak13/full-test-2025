<?php

declare(strict_types=1);

namespace App\ConsoleCommand;

use App\Command\Handler\ParkVehicleHandler;
use App\Command\ParkVehicleCommand;
use App\Service\FleetService;
use App\Service\LocationService;
use App\Service\VehicleService;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;

#[AsCommand(name: 'app:vehicle:localize', description: 'Localize a vehicle')]
class LocalizeVehicleConsoleCommand extends Command
{
    private const string FLEET_ID_ARG = 'fleetId';
    private const string VEHICLE_IMMAT_ARG = 'vehicleImmat';
    private const string LOCATION_LAT_ARG = 'locationLat';
    private const string LOCATION_LNG_ARG = 'locationLng';

    public function __construct(
        private readonly FleetService $fleetService,
        private readonly VehicleService $vehicleService,
        private readonly LocationService $locationService,
        private readonly ParkVehicleHandler $parkVehicleHandler,
    ) {
        parent::__construct();
        $this->addargument(self::FLEET_ID_ARG, InputArgument::REQUIRED, 'Fleet ID');
        $this->addargument(self::VEHICLE_IMMAT_ARG, InputArgument::REQUIRED, 'Vehicle immat');
        $this->addargument(self::LOCATION_LAT_ARG, InputArgument::REQUIRED, 'Location latitude');
        $this->addargument(self::LOCATION_LNG_ARG, InputArgument::REQUIRED, 'Location longitude');

    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $sfIo = new SymfonyStyle($input, $output);
        $sfIo->info('Localizing vehicle ...');

        $this->fleetService->getFleet($input->getArgument(self::FLEET_ID_ARG));
        $vehicle = $this->vehicleService->getOrCreateVehicle($input->getargument(self::VEHICLE_IMMAT_ARG));
        $location = $this->locationService->getOrCreateLocation(
            (float) $input->getArgument(self::LOCATION_LAT_ARG),
            (float) $input->getArgument(self::LOCATION_LNG_ARG),
        );
        $command = new ParkVehicleCommand($vehicle, $location);
        $this->parkVehicleHandler->handle($command);

        return Command::SUCCESS;
    }
}
