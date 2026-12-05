<?php

declare(strict_types=1);

namespace LiveCamForge\Core;

use LiveCamForge\Repositories\SettingsRepository;
use InvalidArgumentException;

final class AppearanceSettings
{
    private const DISPLAY_MODES = ['catalog', 'catalog_random', 'random_only'];

    private const COLORS = [
        'primary' => '#ff3d83',
        'accent' => '#7757ff',
        'background' => '#0b0b12',
        'surface' => '#151520',
        'text' => '#f5f5fa',
        'muted' => '#a5a5b8',
    ];

    private const PRESETS = [
        'livecamforge' => [
            'colors' => [
                'primary' => '#ff3d83',
                'accent' => '#7757ff',
                'background' => '#0b0b12',
                'surface' => '#151520',
                'text' => '#f5f5fa',
                'muted' => '#a5a5b8',
            ],
            'font' => 'system',
        ],
        'midnight' => [
            'colors' => [
                'primary' => '#5b8cff',
                'accent' => '#8b5cf6',
                'background' => '#080d1b',
                'surface' => '#111a2e',
                'text' => '#f1f5ff',
                'muted' => '#94a3c7',
            ],
            'font' => 'system',
        ],
        'neon' => [
            'colors' => [
                'primary' => '#ff2bd6',
                'accent' => '#00e5ff',
                'background' => '#08070d',
                'surface' => '#15111f',
                'text' => '#f8f5ff',
                'muted' => '#aaa0bb',
            ],
            'font' => 'modern',
        ],
        'velvet' => [
            'colors' => [
                'primary' => '#e94b78',
                'accent' => '#a85578',
                'background' => '#11070b',
                'surface' => '#211017',
                'text' => '#fff3f6',
                'muted' => '#c4a0aa',
            ],
            'font' => 'serif',
        ],
        'ocean' => [
            'colors' => [
                'primary' => '#28b8d8',
                'accent' => '#4f7cff',
                'background' => '#07131b',
                'surface' => '#0d2430',
                'text' => '#effbff',
                'muted' => '#8fb2c0',
            ],
            'font' => 'system',
        ],
        'crimson' => [
            'colors' => [
                'primary' => '#ef3340',
                'accent' => '#ff5a5f',
                'background' => '#0b090a',
                'surface' => '#1b1416',
                'text' => '#fff5f5',
                'muted' => '#bca3a6',
            ],
            'font' => 'system',
        ],
        'luxury_gold' => [
            'colors' => [
                'primary' => '#d4af37',
                'accent' => '#e0c36e',
                'background' => '#0d0b08',
                'surface' => '#1d1912',
                'text' => '#fff9e8',
                'muted' => '#b9aa86',
            ],
            'font' => 'serif',
        ],
        'clean_light' => [
            'colors' => [
                'primary' => '#df3f78',
                'accent' => '#7255d9',
                'background' => '#f5f6fa',
                'surface' => '#ffffff',
                'text' => '#1b1b24',
                'muted' => '#69707d',
            ],
            'font' => 'modern',
        ],
    ];

    private const CARD_STYLES = [
        'default' => [
            'radius' => '15px',
            'gap' => '18px',
            'columns' => 'repeat(4,1fr)',
            'body_padding' => '15px',
            'title_size' => '18px',
            'border' => 'var(--border)',
            'background' => 'var(--panel)',
            'shadow' => 'none',
            'image_ratio' => '4 / 3',
            'hover_lift' => '-3px',
        ],
        'rounded' => [
            'radius' => '24px',
            'gap' => '20px',
            'columns' => 'repeat(4,1fr)',
            'body_padding' => '17px',
            'title_size' => '18px',
            'border' => 'color-mix(in srgb,var(--purple) 22%,var(--border))',
            'background' => 'var(--panel)',
            'shadow' => '0 10px 28px color-mix(in srgb,var(--bg) 72%,transparent)',
            'image_ratio' => '4 / 3',
            'hover_lift' => '-4px',
        ],
        'compact' => [
            'radius' => '11px',
            'gap' => '12px',
            'columns' => 'repeat(5,1fr)',
            'body_padding' => '10px',
            'title_size' => '15px',
            'border' => 'var(--border)',
            'background' => 'var(--panel)',
            'shadow' => 'none',
            'image_ratio' => '1 / 1',
            'hover_lift' => '-2px',
        ],
        'minimal' => [
            'radius' => '8px',
            'gap' => '18px',
            'columns' => 'repeat(4,1fr)',
            'body_padding' => '12px 4px 6px',
            'title_size' => '17px',
            'border' => 'transparent',
            'background' => 'transparent',
            'shadow' => 'none',
            'image_ratio' => '4 / 3',
            'hover_lift' => '-2px',
        ],
    ];

    private const FONTS = [
        'system' => 'Inter,system-ui,-apple-system,Segoe UI,sans-serif',
        'modern' => 'Arial,Helvetica,sans-serif',
        'rounded' => 'Trebuchet MS,Arial,sans-serif',
        'serif' => 'Georgia,Times New Roman,serif',
    ];

    public function __construct(
        private SettingsRepository $settings,
        private Config $config,
        private Translator $translator
    ) {
    }

    public function values(): array
    {
        $locale = $this->translator->locale();
        $font = $this->value('appearance.font', 'system');
        if (!array_key_exists($font, self::FONTS)) {
            $font = 'system';
        }

        $colors = [];
        foreach (self::COLORS as $name => $default) {
            $stored = strtolower($this->value('appearance.color.' . $name, $default));
            $colors[$name] = self::isColor($stored) ? $stored : $default;
        }

        $cardStyle = $this->value('appearance.card_style', 'default');
        if (!array_key_exists($cardStyle, self::CARD_STYLES)) {
            $cardStyle = 'default';
        }

        return [
            'site_name' => $this->boundedValue('site.name', (string) $this->config->get('name', 'LiveCamForge'), 80),
            'display_mode' => $this->displayMode(),
            'random_navigation_label' => $this->boundedValue('appearance.random.navigation_label', 'Random Cam', 60),
            'random_page_title' => $this->boundedValue('appearance.random.page_title', 'Random Live Cam', 120),
            'random_page_subtitle' => $this->boundedValue('appearance.random.page_subtitle', 'Discover someone live right now.', 220),
            'random_slug' => $this->randomSlug(),
            'random_show_name' => $this->value('appearance.random.show_name', '1') !== '0',
            'random_show_age' => $this->value('appearance.random.show_age', '1') !== '0',
            'random_show_country' => $this->value('appearance.random.show_country', '1') !== '0',
            'random_show_tags' => $this->value('appearance.random.show_tags', '0') !== '0',
            'random_show_provider' => $this->value('appearance.random.show_provider', '0') !== '0',
            'random_mobile_swipe' => $this->value('appearance.random.mobile_swipe', '1') !== '0',
            'random_next_label' => $this->boundedValue('appearance.random.next_label', 'Next Cam', 60),
            'random_join_label' => $this->boundedValue('appearance.random.join_label', 'Join Chat', 60),
            'random_show_issue' => $this->value('appearance.random.show_issue', '1') !== '0',
            'adblock_warning_enabled' => $this->value('appearance.adblock.enabled', '1') !== '0',
            'adblock_warning_mode' => in_array($this->value('appearance.adblock.mode', 'detected'), ['detected', 'playback_error'], true) ? $this->value('appearance.adblock.mode', 'detected') : 'detected',
            'adblock_warning_message' => $this->boundedValue('appearance.adblock.message', '', 400),
            'random_popular_boost_interval' => max(0, min(100, (int) $this->value('appearance.random.popular_boost_interval', '5'))),
            'random_popular_pool_size' => max(1, min(500, (int) $this->value('appearance.random.popular_pool_size', '50'))),
            'random_show_catalog_cta' => $this->value('appearance.random.show_catalog_cta', '1') !== '0',
            'random_catalog_cta_button' => $this->boundedValue('appearance.random.catalog_cta_button', 'Try Random Cam', 60),
            'random_show_browse_catalog' => $this->value('appearance.random.show_browse_catalog', '1') !== '0',
            'logo_file' => $this->safeFilename($this->settings->get('branding.logo_file')),
            'favicon_file' => $this->safeFilename($this->settings->get('branding.favicon_file')),
            'colors' => $colors,
            'font' => $font,
            'preset' => self::detectPreset($colors, $font),
            'font_stack' => self::FONTS[$font],
            'card_style' => $cardStyle,
            'card_style_values' => self::CARD_STYLES[$cardStyle],
            'show_hero' => $this->value('appearance.show_hero', '1') !== '0',
            'hero_eyebrow' => $this->localizedBoundedValue('hero_eyebrow', $this->translator->get('home.eyebrow'), 120),
            'hero_title' => $this->localizedBoundedValue('hero_title', $this->translator->get('home.title'), 180),
            'hero_intro' => $this->localizedBoundedValue('hero_intro', $this->translator->get('home.intro'), 400),
            'footer_text' => $this->localizedBoundedValue('footer_text', '', 240),
            'localized_content' => $this->localizedContent(),
            'locale' => $locale,
        ];
    }

    /** @return array<string, array<string, string>> */
    private function localizedContent(): array
    {
        $content = [];
        foreach ($this->translator->available() as $locale => $_language) {
            $content[(string) $locale] = [
                'hero_eyebrow' => $this->exactBoundedValue('content.' . $locale . '.hero_eyebrow', 120),
                'hero_title' => $this->exactBoundedValue('content.' . $locale . '.hero_title', 180),
                'hero_intro' => $this->exactBoundedValue('content.' . $locale . '.hero_intro', 400),
                'footer_text' => $this->exactBoundedValue('content.' . $locale . '.footer_text', 240),
            ];
        }
        return $content;
    }

    public function save(array $input): void
    {
        $siteName = self::requiredText($input['site_name'] ?? '', 80);
        $font = (string) ($input['font'] ?? 'system');
        if (!array_key_exists($font, self::FONTS)) {
            throw new InvalidArgumentException('font');
        }

        $displayMode = (string) ($input['display_mode'] ?? 'catalog');
        if (!in_array($displayMode, self::DISPLAY_MODES, true)) {
            throw new InvalidArgumentException('display_mode');
        }
        $randomSlug = strtolower(trim((string) ($input['random_slug'] ?? 'random')));
        if (preg_match('/^[a-z0-9][a-z0-9-]{0,60}$/', $randomSlug) !== 1) {
            throw new InvalidArgumentException('random_slug');
        }

        $randomPopularBoostInterval = filter_var($input['random_popular_boost_interval'] ?? 5, FILTER_VALIDATE_INT, ['options' => ['min_range' => 0, 'max_range' => 100]]);
        if ($randomPopularBoostInterval === false) {
            throw new InvalidArgumentException('random_popular_boost_interval');
        }
        $randomPopularPoolSize = filter_var($input['random_popular_pool_size'] ?? 50, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 500]]);
        if ($randomPopularPoolSize === false) {
            throw new InvalidArgumentException('random_popular_pool_size');
        }

        $adblockMode = (string) ($input['adblock_warning_mode'] ?? 'detected');
        if (!in_array($adblockMode, ['detected', 'playback_error'], true)) {
            throw new InvalidArgumentException('adblock_warning_mode');
        }

        $cardStyle = (string) ($input['card_style'] ?? 'default');
        if (!array_key_exists($cardStyle, self::CARD_STYLES)) {
            throw new InvalidArgumentException('card_style');
        }

        $values = [
            'site.name' => $siteName,
            'appearance.display_mode' => $displayMode,
            'appearance.random.navigation_label' => self::requiredText($input['random_navigation_label'] ?? 'Random Cam', 60),
            'appearance.random.page_title' => self::requiredText($input['random_page_title'] ?? 'Random Live Cam', 120),
            'appearance.random.page_subtitle' => self::optionalText($input['random_page_subtitle'] ?? '', 220),
            'appearance.random.slug' => $randomSlug,
            'appearance.random.show_name' => isset($input['random_show_name']) ? '1' : '0',
            'appearance.random.show_age' => isset($input['random_show_age']) ? '1' : '0',
            'appearance.random.show_country' => isset($input['random_show_country']) ? '1' : '0',
            'appearance.random.show_tags' => isset($input['random_show_tags']) ? '1' : '0',
            'appearance.random.show_provider' => isset($input['random_show_provider']) ? '1' : '0',
            'appearance.random.mobile_swipe' => isset($input['random_mobile_swipe']) ? '1' : '0',
            'appearance.random.next_label' => self::requiredText($input['random_next_label'] ?? 'Next Cam', 60),
            'appearance.random.join_label' => self::requiredText($input['random_join_label'] ?? 'Join Chat', 60),
            'appearance.random.show_issue' => isset($input['random_show_issue']) ? '1' : '0',
            'appearance.adblock.enabled' => isset($input['adblock_warning_enabled']) ? '1' : '0',
            'appearance.adblock.mode' => $adblockMode,
            'appearance.adblock.message' => self::optionalText($input['adblock_warning_message'] ?? '', 400),
            'appearance.random.popular_boost_interval' => (string) $randomPopularBoostInterval,
            'appearance.random.popular_pool_size' => (string) $randomPopularPoolSize,
            'appearance.random.show_catalog_cta' => isset($input['random_show_catalog_cta']) ? '1' : '0',
            'appearance.random.catalog_cta_button' => self::requiredText($input['random_catalog_cta_button'] ?? 'Try Random Cam', 60),
            'appearance.random.show_browse_catalog' => isset($input['random_show_browse_catalog']) ? '1' : '0',
            'appearance.font' => $font,
            'appearance.card_style' => $cardStyle,
            'appearance.show_hero' => isset($input['show_hero']) ? '1' : '0',
        ];

        foreach (self::COLORS as $name => $default) {
            $color = strtolower(trim((string) ($input['color_' . $name] ?? $default)));
            if (!self::isColor($color)) {
                throw new InvalidArgumentException('color_' . $name);
            }
            $values['appearance.color.' . $name] = $color;
        }

        foreach ($this->translator->available() as $locale => $_language) {
            foreach ([
                'hero_eyebrow' => 120,
                'hero_title' => 180,
                'hero_intro' => 400,
                'footer_text' => 240,
            ] as $field => $maximum) {
                $key = $field . '_' . $locale;
                if (array_key_exists($key, $input)) {
                    $submitted = $input[$key];
                } elseif ($locale === $this->translator->locale() && array_key_exists($field, $input)) {
                    // Backward compatibility with the pre-0.24.10 form.
                    $submitted = $input[$field];
                } else {
                    continue;
                }
                $text = self::optionalText($submitted, $maximum);
                $values['content.' . $locale . '.' . $field] = $text === '' ? null : $text;
            }
        }

        $this->settings->setMany($values);
    }

    public function reset(): void
    {
        $values = [
            'site.name' => null,
            'appearance.display_mode' => null,
            'appearance.random.navigation_label' => null,
            'experience.providers.catalog' => null,
            'experience.providers.random' => null,
            'appearance.random.page_title' => null,
            'appearance.random.page_subtitle' => null,
            'appearance.random.slug' => null,
            'appearance.random.show_name' => null,
            'appearance.random.show_age' => null,
            'appearance.random.show_country' => null,
            'appearance.random.show_tags' => null,
            'appearance.random.show_provider' => null,
            'appearance.random.mobile_swipe' => null,
            'appearance.random.next_label' => null,
            'appearance.random.join_label' => null,
            'appearance.random.show_issue' => null,
            'appearance.adblock.enabled' => null,
            'appearance.adblock.mode' => null,
            'appearance.adblock.message' => null,
            'appearance.random.show_catalog_cta' => null,
            'appearance.random.catalog_cta_button' => null,
            'appearance.random.show_browse_catalog' => null,
            'appearance.font' => null,
            'appearance.card_style' => null,
            'appearance.show_hero' => null,
        ];
        foreach (array_keys(self::COLORS) as $name) {
            $values['appearance.color.' . $name] = null;
        }
        foreach ($this->translator->available() as $locale => $_language) {
            foreach (['hero_eyebrow', 'hero_title', 'hero_intro', 'footer_text'] as $field) {
                $values['content.' . $locale . '.' . $field] = null;
            }
        }
        $this->settings->setMany($values);
    }


    public static function displayModes(): array
    {
        return self::DISPLAY_MODES;
    }

    private function displayMode(): string
    {
        $mode = $this->value('appearance.display_mode', 'catalog');
        return in_array($mode, self::DISPLAY_MODES, true) ? $mode : 'catalog';
    }

    private function randomSlug(): string
    {
        $slug = strtolower($this->value('appearance.random.slug', 'random'));
        return preg_match('/^[a-z0-9][a-z0-9-]{0,60}$/', $slug) === 1 ? $slug : 'random';
    }

    public static function fontNames(): array
    {
        return array_keys(self::FONTS);
    }

    public static function themePresets(): array
    {
        return self::PRESETS;
    }

    public static function cardStyles(): array
    {
        return self::CARD_STYLES;
    }

    public static function detectPreset(array $colors, string $font): string
    {
        foreach (self::PRESETS as $name => $preset) {
            if ($font === $preset['font'] && $colors === $preset['colors']) {
                return $name;
            }
        }
        return 'custom';
    }

    private function value(string $key, string $default): string
    {
        $value = $this->settings->get($key);
        return $value === null ? $default : $value;
    }

    private function localizedBoundedValue(string $field, string $default, int $maximum): string
    {
        foreach (array_values(array_unique([$this->translator->locale(), $this->translator->fallbackLocale(), 'en'])) as $locale) {
            $value = $this->settings->get('content.' . $locale . '.' . $field);
            if ($value !== null && $value !== '' && strlen($value) <= $maximum) {
                return $value;
            }
        }
        return $default;
    }

    private function exactBoundedValue(string $key, int $maximum): string
    {
        $value = $this->settings->get($key);
        return $value !== null && strlen($value) <= $maximum ? $value : '';
    }

    private function boundedValue(string $key, string $default, int $maximum): string
    {
        $value = $this->settings->get($key);
        if ($value === null || $value === '' || strlen($value) > $maximum) {
            return $default;
        }
        return $value;
    }

    private function safeFilename(?string $filename): ?string
    {
        return is_string($filename) && $filename !== '' && basename($filename) === $filename
            ? $filename
            : null;
    }

    private static function isColor(string $color): bool
    {
        return preg_match('/^#[0-9a-f]{6}$/i', $color) === 1;
    }

    private static function requiredText(mixed $value, int $maximum): string
    {
        $text = trim((string) $value);
        if ($text === '' || strlen($text) > $maximum) {
            throw new InvalidArgumentException('text');
        }
        return $text;
    }

    private static function optionalText(mixed $value, int $maximum): string
    {
        $text = trim((string) $value);
        if (strlen($text) > $maximum) {
            throw new InvalidArgumentException('text');
        }
        return $text;
    }
}
