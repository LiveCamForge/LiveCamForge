<?php

declare(strict_types=1);

namespace LiveCamForge\Repositories;

use LiveCamForge\Core\Config;
use LiveCamForge\Core\Niche;
use LiveCamForge\Core\Translator;
use PDO;
use RuntimeException;

final class NicheRepository
{
    public function __construct(private PDO $pdo, private Config $config, private array $locales)
    {
        $this->locales = array_values(array_filter(array_unique(array_map('strval', $locales)),
            static fn (string $locale): bool => preg_match('/^[a-z]{2}(?:-[A-Z]{2})?$/', $locale) === 1));
        if ($this->locales === []) {
            $this->locales = ['en'];
        }
    }

    /** @return array<string,array<string,mixed>> */
    public function records(): array
    {
        $rows = $this->pdo->query('SELECT * FROM niches ORDER BY sort_order, slug')->fetchAll(PDO::FETCH_ASSOC);
        $records = [];
        foreach ($rows as $row) {
            $mappings = json_decode((string) $row['mappings_json'], true);
            $content = json_decode((string) $row['content_json'], true);
            $slug = (string) $row['slug'];
            $records[$slug] = [
                'slug' => $slug,
                'enabled' => (bool) $row['enabled'],
                'index' => (bool) $row['indexable'],
                'show_in_navigation' => (bool) $row['show_in_navigation'],
                'minimum_results' => (int) $row['minimum_results'],
                'sort_order' => (int) $row['sort_order'],
                'mappings' => is_array($mappings) ? $mappings : [],
                'content' => is_array($content) ? $content : [],
                'updated_at' => (string) $row['updated_at'],
            ];
        }
        return $records;
    }

    /** @return array<string,array<string,mixed>> */
    public function enabled(Translator $translator): array
    {
        $enabled = [];
        foreach ($this->records() as $slug => $record) {
            if (!$record['enabled']) {
                continue;
            }
            $enabled[$slug] = Niche::normalize($record, $translator);
        }
        return $enabled;
    }

    public function find(string $slug): ?array
    {
        return $this->records()[strtolower(trim($slug))] ?? null;
    }

    /** @return array<string,array<string,list<string>>> */
    public function enabledMappings(): array
    {
        $result = [];
        foreach ($this->records() as $slug => $record) {
            if (!$record['enabled']) {
                continue;
            }
            $mapping = [];
            foreach (is_array($record['mappings']) ? $record['mappings'] : [] as $provider => $tags) {
                if (!is_string($provider) || !is_array($tags)) {
                    continue;
                }
                $normalized = [];
                foreach ($tags as $tag) {
                    $canonical = Niche::canonicalTag((string) $tag);
                    if ($canonical !== '') {
                        $normalized[$canonical] = true;
                    }
                }
                if ($normalized !== []) {
                    $mapping[strtolower($provider)] = array_keys($normalized);
                }
            }
            if ($mapping !== []) {
                $result[$slug] = $mapping;
            }
        }
        return $result;
    }

    public function save(array $input, array $providers): string
    {
        $originalSlug = strtolower(trim((string) ($input['original_slug'] ?? '')));
        $slug = strtolower(trim((string) ($input['slug'] ?? '')));
        if (preg_match('/^[a-z0-9][a-z0-9-]{0,60}$/', $slug) !== 1) {
            throw new RuntimeException('Invalid niche slug.');
        }
        if ($originalSlug !== '' && $originalSlug !== $slug) {
            throw new RuntimeException('Published niche slugs cannot be renamed. Create a new niche instead.');
        }
        if ($originalSlug === '' && $this->find($slug) !== null) {
            throw new RuntimeException('This niche slug already exists.');
        }

        $existing = $this->find($slug);
        $mappings = is_array($existing['mappings'] ?? null) ? $existing['mappings'] : [];
        $mappingProviders = array_values(array_unique(array_merge(['generic'], $providers)));
        foreach ($mappingProviders as $provider) {
            $raw = (string) ($input['mapping_' . $provider] ?? '');
            $tags = preg_split('/[\r\n,]+/', $raw, -1, PREG_SPLIT_NO_EMPTY) ?: [];
            $clean = [];
            foreach ($tags as $tag) {
                $canonical = Niche::canonicalTag((string) $tag);
                if ($canonical !== '') {
                    $clean[$canonical] = true;
                }
            }
            if ($clean !== []) {
                $mappings[$provider] = array_keys($clean);
            } else {
                unset($mappings[$provider]);
            }
        }
        if (isset($input['enabled']) && $mappings === []) {
            throw new RuntimeException('Enabled niches need at least one matching tag.');
        }

        $content = is_array($existing['content'] ?? null) ? $existing['content'] : [];
        foreach ($this->locales as $locale) {
            $content[$locale] = [
                'title' => self::text($input['title_' . $locale] ?? '', 160),
                'heading' => self::text($input['heading_' . $locale] ?? '', 180),
                'description' => self::text($input['description_' . $locale] ?? '', 320),
                'eyebrow' => self::text($input['eyebrow_' . $locale] ?? '', 100),
                'intro' => self::text($input['intro_' . $locale] ?? '', 3000),
                'body' => self::text($input['body_' . $locale] ?? '', 30000),
                'faq' => $this->faq($input, $locale),
            ];
        }
        $siteLocale = (string) $this->config->get('locale', 'en');
        $fallbackLocale = (string) $this->config->get('fallback_locale', 'en');
        $first = reset($content);
        $siteContent = $content[$siteLocale] ?? $content[$fallbackLocale] ?? $content['en'] ?? (is_array($first) ? $first : []);
        if (isset($input['enabled']) && trim((string) ($siteContent['title'] ?? '')) === '') {
            throw new RuntimeException('Published niches require a title in the site language.');
        }
        if (isset($input['indexable']) && (
            trim((string) ($siteContent['title'] ?? '')) === ''
            || trim((string) ($siteContent['description'] ?? '')) === ''
            || trim((string) ($siteContent['intro'] ?? '')) === ''
        )) {
            throw new RuntimeException('Indexable niches require title, meta description and introduction in the site language.');
        }

        $statement = $this->pdo->prepare(
            'INSERT INTO niches (slug, enabled, indexable, show_in_navigation, minimum_results, sort_order, mappings_json, content_json) '
            . 'VALUES (:slug,:enabled,:indexable,:show_nav,:minimum_results,:sort_order,:mappings,:content) '
            . 'ON DUPLICATE KEY UPDATE enabled=VALUES(enabled), indexable=VALUES(indexable), '
            . 'show_in_navigation=VALUES(show_in_navigation), minimum_results=VALUES(minimum_results), '
            . 'sort_order=VALUES(sort_order), mappings_json=VALUES(mappings_json), content_json=VALUES(content_json)'
        );
        $statement->execute([
            'slug' => $slug,
            'enabled' => isset($input['enabled']) ? 1 : 0,
            'indexable' => isset($input['indexable']) ? 1 : 0,
            'show_nav' => isset($input['show_in_navigation']) ? 1 : 0,
            'minimum_results' => max(0, min(500, (int) ($input['minimum_results'] ?? 8))),
            'sort_order' => max(0, min(999, (int) ($input['sort_order'] ?? 100))),
            'mappings' => json_encode($mappings, JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR),
            'content' => json_encode($content, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR),
        ]);
        return $slug;
    }

    public function delete(string $slug): void
    {
        $statement = $this->pdo->prepare('DELETE FROM niches WHERE slug = :slug');
        $statement->execute(['slug' => strtolower(trim($slug))]);
    }

    private function faq(array $input, string $locale): array
    {
        $faq = [];
        for ($i = 0; $i < 5; $i++) {
            $question = self::text($input['faq_question_' . $locale][$i] ?? '', 300);
            $answer = self::text($input['faq_answer_' . $locale][$i] ?? '', 2000);
            if ($question !== '' && $answer !== '') {
                $faq[] = ['question' => $question, 'answer' => $answer];
            }
        }
        return $faq;
    }

    private static function text(mixed $value, int $max): string
    {
        $value = trim((string) $value);
        return function_exists('mb_substr')
            ? trim(mb_substr($value, 0, $max, 'UTF-8'))
            : trim(substr($value, 0, $max));
    }
}
