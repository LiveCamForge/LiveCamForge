<?php

declare(strict_types=1);

namespace LiveCamForge\Core;

use LiveCamForge\Repositories\SettingsRepository;
use InvalidArgumentException;

final class ExperienceProviders
{
    public function __construct(private SettingsRepository $settings, private array $enabled) {}

    public static function resolve(?string $stored, array $enabled, array $defaults, bool $random = false): array
    {
        $selection = $stored === null ? $defaults : json_decode($stored, true);
        $selection = is_array($selection) ? $selection : [];
        return array_values(array_filter($enabled, static fn (string $name): bool =>
            in_array($name, $selection, true) && (!$random || $name !== 'livejasmin')));
    }

    public function values(array $catalog): array
    {
        $defaults = $catalog['mode'] === 'single' ? [$catalog['primary_provider']] : $this->enabled;
        return [
            'catalog' => self::resolve($this->settings->get('experience.providers.catalog'), $this->enabled, $defaults),
            'random' => self::resolve($this->settings->get('experience.providers.random'), $this->enabled, $defaults, true),
        ];
    }

    public function validated(array $input): array
    {
        if (!isset($input['experience_providers_present'])) return [];
        $values = [];
        foreach (['catalog', 'random'] as $mode) {
            $submitted = $input['experience_' . $mode . '_providers'] ?? [];
            if (!is_array($submitted)) throw new InvalidArgumentException('providers');
            $selected = self::resolve(json_encode($submitted), $this->enabled, [], $mode === 'random');
            $display = (string) ($input['display_mode'] ?? 'catalog');
            $required = $mode === 'catalog' ? $display !== 'random_only' : $display !== 'catalog';
            if ($required && $selected === []) throw new InvalidArgumentException('providers');
            $values['experience.providers.' . $mode] = json_encode($selected);
        }
        return $values;
    }
}
