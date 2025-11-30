<?php

namespace Infra\Repositories;

use Domain\Vehicle;
use Infra\DbConnection;

readonly class VehicleRepository
{
    public function __construct(
        private DbConnection $connection,
    ) {
    }

    public function save(Vehicle $vehicle): void
    {
        $existingVehicle = $this->getByImmat($vehicle->immat);
        if ($existingVehicle === null) {
            $this->connection->execute(
                "INSERT INTO vehicle (immat) VALUES ('$vehicle->immat')"
            );
        }
        if ($vehicle->location !== null) {
            $locationId = $vehicle->location->id;
            $this->connection->execute(
                "UPDATE vehicle SET location_id = '$locationId' WHERE immat = '$vehicle->immat'"
            );
        }
    }

    public function getByImmat(string $immat): ?Vehicle
    {
        $result = $this->connection->query(
            "SELECT * FROM vehicle WHERE immat = '$immat'"
        );
        if (count($result) > 0) {
            return new Vehicle($result[0]['immat']);
        }

        return null;
    }
}
