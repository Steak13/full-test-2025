<?php

namespace Infra\Repositories;

use Domain\Location;
use Infra\DbConnection;

readonly class LocationRepository
{
    public function __construct(
        private DbConnection $connection,
    ) {
    }

    public function save(Location $location): void
    {
        $this->connection->execute(
            "INSERT INTO location (id, lat, lng) VALUES ('$location->id', $location->lat, $location->lng)"
        );
    }

    public function getByLatAndLng(float $lat, float $lng): ?Location
    {
        $result = $this->connection->query(
            "SELECT * FROM location WHERE lat = $lat AND lng = $lng"
        );
        if (count($result) > 0) {
            return new Location($result[0]['lat'], $result[0]['lng']);
        }

        return null;
    }
}
