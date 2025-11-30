<?php

declare(strict_types=1);

namespace App\ConsoleCommand;

use App\Command\Handler\RegisterVehicleHandler;
use App\Command\RegisterVehicleCommand;
use App\Service\FleetService;
use App\Service\VehicleService;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;

#[AsCommand(name: 'app:vehicle:register', description: 'Register a vehicle in a fleet')]
class RegisterVehicleConsoleCommand extends Command
{
    private const string FLEET_ID_ARG = 'fleetId';
    private const string VEHICLE_IMMAT_ARG = 'vehicleImmat';
    public function __construct(
        private readonly FleetService $fleetService,
        private readonly VehicleService $vehicleService,
        private readonly RegisterVehicleHandler $registerVehicleHandler,
    ) {
        parent::__construct();
        $this->addargument(self::FLEET_ID_ARG, InputArgument::REQUIRED, 'Fleet ID');
        $this->addargument(self::VEHICLE_IMMAT_ARG, InputArgument::REQUIRED, 'Vehicle immat');
    }
    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $sfIo = new SymfonyStyle($input, $output);
        $sfIo->info('Registering vehicle in fleet ...');

        $fleet = $this->fleetService->getFleet($input->getArgument(self::FLEET_ID_ARG));
        $vehicle = $this->vehicleService->getOrCreateVehicle($input->getargument(self::VEHICLE_IMMAT_ARG));
        $command = new RegisterVehicleCommand($fleet, $vehicle);
        $this->registerVehicleHandler->handle($command);

        $sfIo->success('Vehicle registered successfully.');

        return Command::SUCCESS;
    }
}
