<?php

declare(strict_types=1);

namespace LiveCamForge\Core;

final class Niche
{
    /** @return array<string,mixed> */
    public static function normalize(array $definition, Translator $translator): array
    {
        $slug = strtolower(trim((string) ($definition['slug'] ?? '')));
        $contentDefinitions = is_array($definition['content'] ?? null) ? $definition['content'] : [];
        $first = reset($contentDefinitions);
        $content = $contentDefinitions[$translator->locale()]
            ?? $contentDefinitions[$translator->fallbackLocale()]
            ?? $contentDefinitions['en']
            ?? (is_array($first) ? $first : []);
        $content = is_array($content) ? $content : [];
        $title = trim((string) ($content['title'] ?? '')) ?: ucwords(str_replace('-', ' ', $slug));
        $heading = trim((string) ($content['heading'] ?? '')) ?: $title;
        $faq = [];
        foreach (is_array($content['faq'] ?? null) ? $content['faq'] : [] as $item) {
            if (!is_array($item)) {
                continue;
            }
            $question = trim((string) ($item['question'] ?? ''));
            $answer = trim((string) ($item['answer'] ?? ''));
            if ($question !== '' && $answer !== '') {
                $faq[] = ['question' => $question, 'answer' => $answer];
            }
        }

        return [
            'slug' => $slug,
            'route_type' => 'niche',
            'enabled' => (bool) ($definition['enabled'] ?? false),
            'index' => (bool) ($definition['index'] ?? false),
            'show_in_navigation' => (bool) ($definition['show_in_navigation'] ?? true),
            'minimum_results' => max(0, min(500, (int) ($definition['minimum_results'] ?? 8))),
            'sort_order' => max(0, min(999, (int) ($definition['sort_order'] ?? 100))),
            'mappings' => is_array($definition['mappings'] ?? null) ? $definition['mappings'] : [],
            'filters' => ['niche' => $slug, 'sort' => 'popular'],
            'title' => $title,
            'heading' => $heading,
            'description' => trim((string) ($content['description'] ?? '')),
            'eyebrow' => trim((string) ($content['eyebrow'] ?? '')) ?: 'Niche',
            'intro' => trim((string) ($content['intro'] ?? '')),
            'body' => trim((string) ($content['body'] ?? '')),
            'faq' => $faq,
            'content' => $contentDefinitions,
            'updated_at' => isset($definition['updated_at']) ? (string) $definition['updated_at'] : null,
        ];
    }

    public static function canonicalTag(string $tag): string
    {
        $tag = strtolower(trim(ltrim($tag, '#')));
        $tag = preg_replace('/[^a-z0-9]+/', '-', $tag) ?? '';
        return trim($tag, '-');
    }
}
