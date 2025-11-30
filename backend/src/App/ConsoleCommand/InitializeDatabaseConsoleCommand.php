<?php

declare(strict_types=1);

namespace App\ConsoleCommand;

use Infra\DbConnection;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;

#[AsCommand(name: 'app:db:initialize', description: 'Create db and tables')]
class InitializeDatabaseConsoleCommand extends Command
{
    public function __construct(
        private readonly DbConnection $dbConnection,
    ) {
        parent::__construct();
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $sfIo = new SymfonyStyle($input, $output);
        $sfIo->info('Database initialization started.');
        $sfIo->info('Dropping existing tables ...');
        $this->dbConnection->execute('DROP TABLE IF EXISTS fleet CASCADE');
        $this->dbConnection->execute('DROP TABLE IF EXISTS vehicle CASCADE');
        $this->dbConnection->execute('DROP TABLE IF EXISTS fleet_vehicle CASCADE');
        $this->dbConnection->execute('DROP TABLE IF EXISTS location CASCADE');
        $sfIo->info('Creating tables ...');
        $this->dbConnection->execute(
            'CREATE TABLE IF NOT EXISTS fleet (
                id VARCHAR(255) PRIMARY KEY
            )'
        );
        $this->dbConnection->execute(
            'CREATE TABLE IF NOT EXISTS location (
                id VARCHAR(255) PRIMARY KEY,
                lat DOUBLE PRECISION,
                lng DOUBLE PRECISION
            )'
        );
        $this->dbConnection->execute(
            'CREATE TABLE IF NOT EXISTS vehicle (
                immat VARCHAR(255) PRIMARY KEY,
                location_id VARCHAR(255),
                CONSTRAINT fk_location
                    FOREIGN KEY (location_id) 
                    REFERENCES location (id) 
            )'
        );
        $this->dbConnection->execute(
            'CREATE TABLE IF NOT EXISTS fleet_vehicle (
                fleet_id VARCHAR(255) NOT NULL,
                vehicle_immat VARCHAR(255) NOT NULL,
                PRIMARY KEY (fleet_id, vehicle_immat),
                CONSTRAINT fk_fleet
                    FOREIGN KEY (fleet_id) 
                    REFERENCES fleet (id) 
                    ON DELETE CASCADE,
                CONSTRAINT fk_vehicle
                    FOREIGN KEY (vehicle_immat) 
                    REFERENCES vehicle (immat) 
                    ON DELETE CASCADE
            )'
        );
        $sfIo->success('Database initialization completed.');

        return self::SUCCESS;
    }
}
