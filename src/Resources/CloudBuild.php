<?php

declare(strict_types=1);

namespace Nexora\Sdk\Resources;

use Nexora\Sdk\Http\HttpClient;

/**
 * Build a management system by code, the same way the Cloud builder does on screen.
 * Test keys only (scopes builder:read / builder:write); nothing is published.
 *
 *   $result = $nexora->cloud()->build()->applyTemplate('school', ['name' => 'Greenfield School']);
 *   $app = $nexora->cloud()->build()->app($result['application']['id']);
 *   $app->createEntity(['name' => 'Club', 'key' => 'club']);
 */
final class CloudBuild
{
    public function __construct(private readonly HttpClient $client)
    {
    }

    /** Starter templates: school, hospital, hotel, pharmacy, company, blank. */
    public function templates(): array
    {
        return $this->client->get('/cloud/build/templates');
    }

    /** @param array<string, mixed> $input name, description, slug */
    public function applyTemplate(string $key, array $input = []): array
    {
        return $this->client->post('/cloud/build/templates/' . rawurlencode($key) . '/apply', $input);
    }

    /** What your plan allows (applications, entities per application, fields, roles ...). */
    public function limits(): array
    {
        return $this->client->get('/cloud/build/limits');
    }

    public function applications(): mixed
    {
        return $this->client->get('/cloud/build/applications');
    }

    /** @param array<string, mixed> $input name, description, category, customOrganizationType */
    public function create(array $input): array
    {
        return $this->client->post('/cloud/build/applications', $input);
    }

    public function app(string $applicationId): BuildApplication
    {
        return new BuildApplication($this->client, $applicationId);
    }

    /** Whole-application import: inspect first (nothing is written), then import with the plan token. */
    public function inspectBlueprint(array $input): array
    {
        return $this->client->post('/cloud/build/blueprints/inspect', $input);
    }

    public function importBlueprint(array $input): array
    {
        return $this->client->post('/cloud/build/blueprints/import', $input);
    }
}
