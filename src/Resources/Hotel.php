<?php

declare(strict_types=1);

namespace Nexora\Sdk\Resources;

use Nexora\Sdk\Http\HttpClient;
use Nexora\Sdk\Http\RequestOptions;

/**
 * Hotel sector resource for the Nexora Developer API.
 */
final class Hotel
{
    public function __construct(
        private readonly HttpClient $client
    ) {
    }

    public function listRooms(array $query = []): array
    {
        return $this->client->get('/hotel/rooms', $query);
    }

    public function listReservations(array $query = []): array
    {
        return $this->client->get('/hotel/reservations', $query);
    }

    public function createReservation(array $data, ?string $idempotencyKey = null): array
    {
        return $this->client->post('/hotel/reservations', $data, new RequestOptions(idempotencyKey: $idempotencyKey));
    }

    /**
     * Rooms that can be booked for the dates (GET /hotel/availability).
     * Query: arrivalDate and departureDate (YYYY-MM-DD) are required; adults, children, roomTypeId, promoCode are optional.
     */
    public function searchAvailability(array $query): array
    {
        return $this->client->get('/hotel/availability', $query);
    }

    public function listGuests(array $query = []): array
    {
        return $this->client->get('/hotel/guests', $query);
    }
}
