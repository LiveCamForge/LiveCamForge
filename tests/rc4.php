<?php
declare(strict_types=1);
if (PHP_SAPI !== 'cli') { http_response_code(404); exit; }
require dirname(__DIR__) . '/app/bootstrap.php';
restore_exception_handler();

use LiveCamForge\Core\ExperienceProviders;
use LiveCamForge\Repositories\SettingsRepository;
use LiveCamForge\Repositories\PerformerRepository;

function check(bool $ok, string $message): void {
    if (!$ok) throw new RuntimeException($message);
}
$enabled = ['chaturbate', 'crakrevenue_streamate', 'livejasmin'];
check(ExperienceProviders::resolve(null, $enabled, $enabled) === $enabled, 'Legacy combined catalog');
check(ExperienceProviders::resolve(null, $enabled, ['chaturbate']) === ['chaturbate'], 'Legacy single catalog');
check(ExperienceProviders::resolve(null, $enabled, $enabled, true) === ['chaturbate', 'crakrevenue_streamate'], 'Keep Direct LiveJasmin excluded');
check(ExperienceProviders::resolve('["chaturbate"]', $enabled, $enabled, true) === ['chaturbate'], 'Exclude Jerkmate only in Random');
check(ExperienceProviders::resolve('["crakrevenue_streamate"]', $enabled, ['chaturbate'], true) === ['crakrevenue_streamate'], 'Random independent of catalog');
check(ExperienceProviders::resolve('["disabled"]', $enabled, $enabled, true) === [], 'Disabled provider must not widen scope');
check(ExperienceProviders::resolve('[]', $enabled, $enabled) === [], 'Explicit empty must stay empty');
check(ExperienceProviders::resolve('invalid', $enabled, $enabled) === [], 'Malformed stored selection fails closed');
check(ExperienceProviders::resolve('["chaturbate","chaturbate"]', $enabled, []) === ['chaturbate'], 'Unique selection');

// No database connection needed: these tests only validate input and build SQL.
$pdo = new class extends PDO { public function __construct() {} };
$selector = new ExperienceProviders(new SettingsRepository($pdo), $enabled);
$input = ['experience_providers_present'=>1, 'display_mode'=>'catalog_random',
    'experience_catalog_providers'=>['chaturbate', 'crakrevenue_streamate'], 'experience_random_providers'=>['chaturbate']];
$values = $selector->validated($input);
check(json_decode($values['experience.providers.random'], true) === ['chaturbate'], 'Save Random selection');
foreach (['catalog', 'random'] as $mode) {
    $invalid = $input;
    $invalid['experience_' . $mode . '_providers'] = [];
    $rejected = false;
    try { $selector->validated($invalid); } catch (InvalidArgumentException) { $rejected = true; }
    check($rejected, 'Reject empty active ' . $mode);
}
$input['display_mode'] = 'random_only'; $input['experience_catalog_providers'] = [];
check($selector->validated($input) !== [], 'Random-only permits unused empty catalog');
$input['display_mode'] = 'catalog'; $input['experience_catalog_providers'] = ['chaturbate']; $input['experience_random_providers'] = [];
check($selector->validated($input) !== [], 'Catalog-only permits unused empty Random');
check($selector->validated([]) === [], 'Legacy forms do not overwrite selections');

$repository = new PerformerRepository($pdo);
$method = new ReflectionMethod($repository, 'buildFilters');
$method->setAccessible(true);
[$where, $params] = $method->invoke($repository, ['providers'=>['chaturbate'], 'niche'=>'cosplay', 'gender'=>'f', 'room_status'=>'public']);
check(str_contains(implode(' ', $where), 'niche_performers'), 'Reuse niche membership query');
check($params['niche_slug'] === 'cosplay' && $params['gender'] === 'f', 'Intersect niche and gender');
[$where] = $method->invoke($repository, ['providers'=>['chaturbate'], 'provider'=>'crakrevenue_streamate']);
check(in_array('1 = 0', $where, true), 'Landing provider cannot escape visibility selection');

fwrite(STDOUT, "RC4 provider and filter regression tests passed.\n");
