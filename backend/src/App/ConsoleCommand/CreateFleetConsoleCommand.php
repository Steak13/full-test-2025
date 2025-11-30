<?php

namespace App\ConsoleCommand;

use App\Command\CreateFleetCommand;
use App\Command\Handler\CreateFleetHandler;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;

#[AsCommand(name: 'app:fleet:create', description: 'Creates a fleet')]
class CreateFleetConsoleCommand extends Command
{
    private const string FLEET_ID_ARG = 'fleetId';
    public function __construct(
        private readonly CreateFleetHandler $createFleetHandler,
    ) {
        parent::__construct();
        $this->addargument(self::FLEET_ID_ARG, InputArgument::REQUIRED, 'Fleet ID');
    }
    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $sfIo = new SymfonyStyle($input, $output);
        $sfIo->info('Creating fleet ...');

        $fleetId = $input->getArgument(self::FLEET_ID_ARG);
        $command = new CreateFleetCommand($fleetId, []);
        $this->createFleetHandler->handle($command);

        $sfIo->success('Fleet created successfully.');

        return Command::SUCCESS;
    }
}
