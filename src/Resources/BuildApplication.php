<?php

declare(strict_types=1);

namespace Nexora\Sdk\Resources;

use Nexora\Sdk\Http\HttpClient;

/** One application you are building (entities, fields, relationships, forms, pages, dashboards, reports, workflows, roles). */
final class BuildApplication
{
    public function __construct(private readonly HttpClient $client, public readonly string $applicationId)
    {
    }

    private function base(): string
    {
        return '/cloud/build/applications/' . rawurlencode($this->applicationId);
    }

    public function get(): array { return $this->client->get($this->base()); }
    /** @param array<string, mixed> $changes */
    public function update(array $changes): array { return $this->client->patch($this->base(), $changes); }
    public function archive(): array { return $this->client->post($this->base() . '/archive', []); }
    public function usage(): array { return $this->client->get($this->base() . '/usage'); }

    // data model
    public function entities(): mixed { return $this->client->get($this->base() . '/entities'); }
    /** @param array<string, mixed> $input name, key, description */
    public function createEntity(array $input): array { return $this->client->post($this->base() . '/entities', $input); }
    /** @param array<string, mixed> $field */
    public function addField(string $entityKey, array $field): array { return $this->client->post($this->base() . '/entities/' . rawurlencode($entityKey) . '/fields', $field); }
    /** @param array<string, mixed> $relationship key, label, targetEntityKey, kind, required */
    public function addRelationship(string $entityKey, array $relationship): array { return $this->client->post($this->base() . '/entities/' . rawurlencode($entityKey) . '/relationships', $relationship); }
    /** A change stays a draft until it is committed. */
    public function commit(string $entityKey, bool $acknowledgeRisks = false): array { return $this->client->post($this->base() . '/entities/' . rawurlencode($entityKey) . '/commit', ['acknowledgeRisks' => $acknowledgeRisks]); }

    // forms, pages, dashboards, reports, workflows, roles
    public function list(string $kind): mixed { return $this->client->get($this->base() . '/' . rawurlencode($kind)); }
    /** @param array<string, mixed> $input */
    public function create(string $kind, array $input): array { return $this->client->post($this->base() . '/' . rawurlencode($kind), $input); }
    public function read(string $kind, string $key): array { return $this->client->get($this->base() . '/' . rawurlencode($kind) . '/' . rawurlencode($key)); }
    /** @param array<string, mixed> $input */
    public function change(string $kind, string $key, array $input): array { return $this->client->put($this->base() . '/' . rawurlencode($kind) . '/' . rawurlencode($key), $input); }
    public function remove(string $kind, string $key): array { return $this->client->delete($this->base() . '/' . rawurlencode($kind) . '/' . rawurlencode($key)); }
    /** Generate the standard form / list page of an entity (kind 'forms' or 'pages'). @param array<string, mixed> $input */
    public function generate(string $kind, array $input): array { return $this->client->post($this->base() . '/' . rawurlencode($kind) . '/generate', $input); }
    public function navigation(): array { return $this->client->get($this->base() . '/navigation'); }
    /** @param array<string, mixed> $input */
    public function saveNavigation(array $input): array { return $this->client->put($this->base() . '/navigation', $input); }

    // the website (draft only: going live is a deliberate step in the Developer Portal)
    public function siteCatalogue(): array { return $this->client->get($this->base() . '/site/catalogue'); }
    public function site(): array { return $this->client->get($this->base() . '/site'); }
    public function applySiteTemplate(string $key): array { return $this->client->post($this->base() . '/site/template', ['key' => $key]); }
    /** @param array<string, mixed> $input blocks, theme, seo and expectedRevision (the revision you read) */
    public function saveSite(array $input): array { return $this->client->put($this->base() . '/site', $input); }
    public function siteEnquiries(): array { return $this->client->get($this->base() . '/site/enquiries'); }

    // the assembled definition
    public function definition(): array { return $this->client->get($this->base() . '/definition'); }
    public function validate(): array { return $this->client->post($this->base() . '/definition/validate', []); }
    /** The portable blueprint of this application. */
    public function blueprint(): array { return $this->client->get($this->base() . '/blueprint'); }

    // sandbox
    public function sandbox(): array { return $this->client->get($this->base() . '/sandbox'); }
    public function provisionSandbox(): array { return $this->client->post($this->base() . '/sandbox', []); }
}
