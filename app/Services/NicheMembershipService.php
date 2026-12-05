<?php

declare(strict_types=1);

namespace LiveCamForge\Services;

use LiveCamForge\Core\Niche;
use LiveCamForge\Models\Performer;
use LiveCamForge\Repositories\NicheRepository;
use PDO;

final class NicheMembershipService
{
    public function __construct(private PDO $pdo, private NicheRepository $niches)
    {
    }

    /** @param list<Performer> $performers */
    public function rebuildProviderFromPerformers(string $provider, array $performers): void
    {
        $provider = strtolower(trim($provider));
        $this->deleteProvider($provider);
        $mappings = $this->niches->enabledMappings();
        if ($mappings === [] || $performers === []) {
            return;
        }
        $rows = [];
        foreach ($performers as $performer) {
            if (!$performer->online || $performer->provider !== $provider) {
                continue;
            }
            foreach ($this->matchingNiches($provider, $performer->tags, $mappings) as $slug) {
                $rows[] = [$slug, $provider, $performer->providerId];
                if (count($rows) >= 1000) {
                    $this->insertRows($rows);
                    $rows = [];
                }
            }
        }
        $this->insertRows($rows);
    }

    public function rebuildAllFromDatabase(): void
    {
        $this->pdo->exec('DELETE FROM niche_performers');
        $mappings = $this->niches->enabledMappings();
        if ($mappings === []) {
            return;
        }
        $statement = $this->pdo->query('SELECT provider, provider_id, tags_json FROM performers WHERE is_online = 1 ORDER BY provider, id');
        $rows = [];
        while ($row = $statement->fetch(PDO::FETCH_ASSOC)) {
            $tags = json_decode((string) $row['tags_json'], true);
            foreach ($this->matchingNiches((string) $row['provider'], is_array($tags) ? $tags : [], $mappings) as $slug) {
                $rows[] = [$slug, (string) $row['provider'], (string) $row['provider_id']];
                if (count($rows) >= 1000) {
                    $this->insertRows($rows);
                    $rows = [];
                }
            }
        }
        $this->insertRows($rows);
    }

    /** @return array<string,int> */
    public function counts(array $slugs): array
    {
        $slugs = array_values(array_unique(array_filter(array_map('strval', $slugs))));
        $counts = array_fill_keys($slugs, 0);
        if ($slugs === []) {
            return $counts;
        }
        $placeholders = implode(',', array_fill(0, count($slugs), '?'));
        $statement = $this->pdo->prepare('SELECT niche_slug, COUNT(*) AS total FROM niche_performers WHERE niche_slug IN (' . $placeholders . ') GROUP BY niche_slug');
        $statement->execute($slugs);
        foreach ($statement->fetchAll(PDO::FETCH_ASSOC) as $row) {
            $counts[(string) $row['niche_slug']] = (int) $row['total'];
        }
        return $counts;
    }

    private function deleteProvider(string $provider): void
    {
        $statement = $this->pdo->prepare('DELETE FROM niche_performers WHERE provider = :provider');
        $statement->execute(['provider' => $provider]);
    }

    /** @param list<array{0:string,1:string,2:string}> $rows */
    private function insertRows(array $rows): void
    {
        if ($rows === []) {
            return;
        }
        $sql = 'INSERT IGNORE INTO niche_performers (niche_slug, provider, provider_id) VALUES '
            . implode(',', array_fill(0, count($rows), '(?,?,?)'));
        $params = [];
        foreach ($rows as $row) {
            array_push($params, ...$row);
        }
        $this->pdo->prepare($sql)->execute($params);
    }

    /** @param list<string> $tags @param array<string,array<string,list<string>>> $mappings @return list<string> */
    private function matchingNiches(string $provider, array $tags, array $mappings): array
    {
        $tagSet = [];
        foreach ($tags as $tag) {
            $canonical = Niche::canonicalTag((string) $tag);
            if ($canonical !== '') {
                $tagSet[$canonical] = true;
            }
        }
        if ($tagSet === []) {
            return [];
        }
        $provider = strtolower($provider);
        $matches = [];
        foreach ($mappings as $slug => $mapping) {
            $wanted = array_merge($mapping['generic'] ?? [], $mapping[$provider] ?? []);
            foreach ($wanted as $tag) {
                if (isset($tagSet[$tag])) {
                    $matches[] = $slug;
                    break;
                }
            }
        }
        return $matches;
    }
}
