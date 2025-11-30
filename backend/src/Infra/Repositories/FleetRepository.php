<?php

namespace Infra\Repositories;

use Domain\Fleet;
use Domain\Vehicle;
use Infra\DbConnection;

readonly class FleetRepository
{
    public function __construct(
        private DbConnection $connection,
    ) {
    }

    public function save(Fleet $fleet): void
    {
        $existingFleet = $this->getById($fleet->id);
        if (null === $existingFleet) {
            $this->connection->execute(
                "INSERT INTO fleet (id) VALUES ($fleet->id)"
            );
        }
        if (count($fleet->vehicles) > 0) {
            foreach ($fleet->vehicles as $vehicle) {
                $this->saveVehicule($fleet, $vehicle);
            }
        }
    }

    public function getById(string $id): ?Fleet
    {
        $result = $this->connection->query(
            "SELECT * FROM fleet WHERE id = '$id'"
        );
        if (count($result) > 0) {
            return new Fleet($result[0]['id'], []);
        }

        return null;
    }

    private function saveVehicule(Fleet $fleet, Vehicle $vehicle): void
    {
        $existingRegistration = $this->connection->query(
            "SELECT * FROM fleet_vehicle WHERE fleet_id = '$fleet->id' AND vehicle_immat = '$vehicle->immat'"
        );
        if (count($existingRegistration) === 0) {
            $this->connection->execute(
                "INSERT INTO fleet_vehicle (fleet_id, vehicle_immat) VALUES ('$fleet->id', '$vehicle->immat')"
            );
        }
    }
}
