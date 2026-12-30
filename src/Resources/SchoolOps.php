<?php

declare(strict_types=1);

namespace Nexora\Sdk\Resources;

use Nexora\Sdk\Http\HttpClient;
use Nexora\Sdk\Http\RequestOptions;

/**
 * School operations: the school's whole management system by code (admissions, students, classes, attendance, timetables,
 * CBT, results and report cards, fees, messaging, library, transport, hostel and payroll). Each call is answered by the
 * school's own route with the school's own rules.
 *
 *   $school = $nexora->schoolOps();
 *   $class  = $school->post('classes', '', ['name' => 'JSS 1', 'section' => 'A', 'capacity' => 40]);
 *   $school->post('cbt', 'exams/' . $examId . '/start', [], ['actAsStudent' => $studentId]);
 *   $school->asStudent($studentId)->get('fees', 'my');
 */
final class SchoolOps
{
    public function __construct(
        private readonly HttpClient $client,
        private readonly ?string $actAsStudent = null
    ) {
    }

    private function url(string $resource, string $path = ''): string
    {
        $rest = ltrim($path, '/');
        $url = '/school-ops/' . rawurlencode($resource);
        if ($rest !== '') {
            $url .= '/' . implode('/', array_map('rawurlencode', explode('/', $rest)));
        }
        return $url;
    }

    /**
     * @param array<string, mixed> $options query, headers, idempotencyKey, actAsStudent
     */
    private function options(array $options): RequestOptions
    {
        $headers = (array) ($options['headers'] ?? []);
        $student = $options['actAsStudent'] ?? $this->actAsStudent;
        if ($student !== null && $student !== '') {
            $headers['X-Act-As-Student'] = (string) $student;
        }
        return new RequestOptions(
            query: (array) ($options['query'] ?? []),
            headers: $headers,
            idempotencyKey: $options['idempotencyKey'] ?? ($options['idempotency_key'] ?? null)
        );
    }

    /**
     * What can be reached, with the module and the permissions each part needs.
     *
     * @return array<int, array<string, mixed>>
     */
    public function catalog(): array
    {
        /** @var array<int, array<string, mixed>> */
        return $this->client->get('/school-ops');
    }

    /** @param array<string, mixed> $options */
    public function get(string $resource, string $path = '', array $options = []): mixed
    {
        return $this->client->request('GET', $this->url($resource, $path), null, $this->options($options));
    }

    /**
     * @param ?array<string, mixed> $body
     * @param array<string, mixed> $options
     */
    public function post(string $resource, string $path = '', ?array $body = null, array $options = []): mixed
    {
        return $this->client->request('POST', $this->url($resource, $path), $body ?? [], $this->options($options));
    }

    /**
     * @param ?array<string, mixed> $body
     * @param array<string, mixed> $options
     */
    public function put(string $resource, string $path = '', ?array $body = null, array $options = []): mixed
    {
        return $this->client->request('PUT', $this->url($resource, $path), $body ?? [], $this->options($options));
    }

    /**
     * @param ?array<string, mixed> $body
     * @param array<string, mixed> $options
     */
    public function patch(string $resource, string $path = '', ?array $body = null, array $options = []): mixed
    {
        return $this->client->request('PATCH', $this->url($resource, $path), $body ?? [], $this->options($options));
    }

    /** @param array<string, mixed> $options */
    public function delete(string $resource, string $path = '', array $options = []): mixed
    {
        return $this->client->request('DELETE', $this->url($resource, $path), null, $this->options($options));
    }

    /** The same calls, run as one student of the school. */
    public function asStudent(string $studentId): self
    {
        return new self($this->client, $studentId);
    }
}
