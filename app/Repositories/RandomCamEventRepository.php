<?php

declare(strict_types=1);

namespace LiveCamForge\Repositories;

use PDO;

final class RandomCamEventRepository
{
    public function __construct(private PDO $pdo)
    {
    }

    public function record(
        string $sessionKey,
        string $eventType,
        ?array $performer = null,
        ?string $method = null,
        ?string $genderFilter = null,
        ?int $elapsedMs = null
    ): void {
        $eventType = $this->token($eventType, 30);
        if (!in_array($eventType, ['view', 'next', 'stream_issue'], true)) {
            return;
        }
        $method = $method === null ? null : $this->token($method, 30);
        $genderFilter = $genderFilter === null ? null : $this->token($genderFilter, 30);
        $elapsedMs = $elapsedMs === null ? null : max(0, min(86400000, $elapsedMs));

        $statement = $this->pdo->prepare(
            'INSERT INTO random_cam_events '
            . '(session_key, performer_id, provider, provider_id, event_type, method, gender_filter, elapsed_ms) '
            . 'VALUES (:session_key, :performer_id, :provider, :provider_id, :event_type, :method, :gender_filter, :elapsed_ms)'
        );
        $statement->execute([
            'session_key' => substr($sessionKey, 0, 32),
            'performer_id' => $performer ? (int) ($performer['id'] ?? 0) ?: null : null,
            'provider' => $performer ? (string) ($performer['provider'] ?? '') ?: null : null,
            'provider_id' => $performer ? (string) ($performer['provider_id'] ?? '') ?: null : null,
            'event_type' => $eventType,
            'method' => $method ?: null,
            'gender_filter' => $genderFilter ?: null,
            'elapsed_ms' => $elapsedMs,
        ]);
    }

    private function token(string $value, int $max): string
    {
        $value = preg_replace('/[^a-z0-9_.-]/i', '', $value) ?? '';
        return substr($value, 0, $max);
    }
}
