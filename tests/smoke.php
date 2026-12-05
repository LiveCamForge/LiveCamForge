<?php

declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

$root = dirname(__DIR__);
$runtimeConfig = require $root . '/app/bootstrap.php';
restore_exception_handler();

function smoke_assert(bool $condition, string $message = 'Smoke assertion failed'): void
{
    if (!$condition) {
        throw new RuntimeException($message);
    }
}
$config = new LiveCamForge\Core\Config(require $root . '/config/app.php');
$provider = new LiveCamForge\Providers\DemoProvider($root . '/database/demo-performers.json');
$performers = $provider->fetch();
$english = new LiveCamForge\Core\Translator($root . '/languages', 'en', 'en');
$italian = new LiveCamForge\Core\Translator($root . '/languages', 'it', 'en');
$frenchWithItalianFallback = new LiveCamForge\Core\Translator($root . '/languages', 'fr', 'it');

smoke_assert($config->get('version') === '1.1.0', 'Unexpected build version: ' . (string) $config->get('version'));
smoke_assert(is_file($root . '/app/Core/SyncPerformanceProfiler.php'));
smoke_assert(str_contains((string) file_get_contents($root . '/bin/sync.php'), '--profile'));
smoke_assert(str_contains((string) file_get_contents($root . '/app/Services/SyncPerformers.php'), "db.upsert_all"));
smoke_assert(str_contains((string) file_get_contents($root . '/app/Services/SyncPerformers.php'), 'upsertMany($performers, $this->dbBatchSize)'));
smoke_assert(str_contains((string) file_get_contents($root . '/app/Repositories/PerformerRepository.php'), 'markProviderOfflineBefore'));
smoke_assert(str_contains((string) file_get_contents($root . '/app/Repositories/PerformerRepository.php'), "db.performers_upsert"));
smoke_assert(str_contains((string) file_get_contents($root . '/app/Repositories/PerformerRepository.php'), "db.geo_delete"));
smoke_assert(str_contains((string) file_get_contents($root . '/app/Repositories/PerformerRepository.php'), "db.geo_insert"));
smoke_assert(str_contains((string) file_get_contents($root . '/app/Repositories/PerformerRepository.php'), "db.existing_lookup"));
smoke_assert(str_contains((string) file_get_contents($root . '/app/Repositories/PerformerRepository.php'), "db.volatile_update"));
smoke_assert(str_contains((string) file_get_contents($root . '/app/Repositories/PerformerRepository.php'), 'volatile_update_mode'));
smoke_assert(str_contains((string) file_get_contents($root . '/app/Repositories/PerformerRepository.php'), 'ON DUPLICATE KEY UPDATE'));
smoke_assert(str_contains((string) file_get_contents($root . '/app/Repositories/PerformerRepository.php'), "rows_structural_unchanged"));
smoke_assert(str_contains((string) file_get_contents($root . '/app/Repositories/PerformerRepository.php'), 'existingStructuralHashes'));
smoke_assert(str_contains((string) file_get_contents($root . '/app/Repositories/PerformerRepository.php'), 'structuralHash'));
smoke_assert(str_contains((string) file_get_contents($root . '/app/Repositories/PerformerRepository.php'), 'volatile_batches'));
smoke_assert(str_contains((string) file_get_contents($root . '/app/Repositories/PerformerRepository.php'), 'structuralChangedFieldsFromRow'));
smoke_assert(str_contains((string) file_get_contents($root . '/app/Repositories/PerformerRepository.php'), 'structural_lookup_mode'));
smoke_assert(str_contains((string) file_get_contents($root . '/app/Repositories/PerformerRepository.php'), "SELECT provider_id, structural_hash FROM performers"));
smoke_assert(str_contains((string) file_get_contents($root . '/app/Repositories/PerformerRepository.php'), "volatile_update_mode', 'case_update_'"));
smoke_assert(str_contains((string) file_get_contents($root . '/bin/sync.php'), "--db-batch="));
smoke_assert(str_contains((string) file_get_contents($root . '/bin/sync.php'), 'min(250, $requestedBatchSize)'));
smoke_assert(str_contains((string) file_get_contents($root . '/admin/index.php'), "innodb_buffer_pool_size"));
smoke_assert(str_contains((string) file_get_contents($root . '/admin/index.php'), "max_allowed_packet"));
smoke_assert(str_contains((string) file_get_contents($root . '/app/Services/SyncPerformers.php'), '$this->dbBatchSize'));
smoke_assert(is_file($root . '/database/migrations/025_add_structural_hash.sql'));
smoke_assert(str_contains((string) file_get_contents($root . '/database/migrations/025_add_structural_hash.sql'), 'ADD COLUMN structural_hash'));
smoke_assert(!str_contains((string) file_get_contents($root . '/app/Repositories/PerformerRepository.php'), 'CREATE TEMPORARY TABLE IF NOT EXISTS lcf_sync_volatile'));
smoke_assert(!str_contains((string) file_get_contents($root . '/app/Repositories/PerformerRepository.php'), "DELETE FROM lcf_sync_volatile"));
smoke_assert(!str_contains((string) file_get_contents($root . '/app/Repositories/PerformerRepository.php'), 'INNER JOIN lcf_sync_volatile AS s'));
smoke_assert(str_contains((string) file_get_contents($root . '/app/Repositories/PerformerRepository.php'), "structural_change."));
smoke_assert(str_contains((string) file_get_contents($root . '/app/Repositories/PerformerRepository.php'), 'structural_combo_'));
smoke_assert(str_contains((string) file_get_contents($root . '/app/Repositories/PerformerRepository.php'), "geo_changed_performers"));
smoke_assert(str_contains((string) file_get_contents($root . '/app/Services/SyncPerformers.php'), "media_cache_maintenance"));
smoke_assert(!str_contains((string) file_get_contents($root . '/app/Services/SyncPerformers.php'), 'providerMediaUrls($this->provider->name())'));
smoke_assert(str_contains((string) file_get_contents($root . '/app/Repositories/PerformerRepository.php'), 'INSERT INTO performers'));


$providerDevelopmentSource = (string) file_get_contents($root . '/docs/PROVIDER_DEVELOPMENT.md');
smoke_assert(str_contains($providerDevelopmentSource, 'app/Providers/ProviderInterface.php'));
smoke_assert(str_contains($providerDevelopmentSource, 'app/Providers/ProviderFactory.php'));
smoke_assert(str_contains($providerDevelopmentSource, 'app/Core/LocalConfigManager.php'));
smoke_assert(str_contains($providerDevelopmentSource, 'app/Postbacks/PostbackHandlerFactory.php'));
smoke_assert(str_contains($providerDevelopmentSource, 'app/Repositories/ConversionRepository.php'));
smoke_assert(str_contains($providerDevelopmentSource, 'app/Services/Cam4ConversionSync.php'));
smoke_assert(str_contains($providerDevelopmentSource, 'crakrevenue_examplecams'));
smoke_assert(str_contains($providerDevelopmentSource, 'CrakRevenueAdapter::providerForOfferId'));
smoke_assert(str_contains($providerDevelopmentSource, 'Definition of done'));
smoke_assert(is_file($root . '/docs/UPGRADE_1.0.0.md'));
smoke_assert(is_file($root . '/docs/UPGRADE_1.0.1.md'));
smoke_assert(is_file($root . '/LICENSE'));
smoke_assert(is_file($root . '/SECURITY.md'));
smoke_assert(is_file($root . '/recruitment-go.php'));
smoke_assert(is_file($root . '/database/migrations/026_add_conversion_sync_runs.sql'));
smoke_assert(is_file($root . '/app/Repositories/ConversionSyncRunRepository.php'));
smoke_assert(str_contains((string) file_get_contents($root . '/bin/sync-conversions.php'), 'ConversionSyncRunRepository'));
smoke_assert(str_contains((string) file_get_contents($root . '/bin/sync-conversions.php'), 'start($provider, \'cron\')'));
smoke_assert(str_contains((string) file_get_contents($root . '/templates/admin.php'), 'admin.conversions.sync_history'));
smoke_assert(str_contains((string) file_get_contents($root . '/docs/CONVERSION_TRACKING.md'), 'Conversion polling observability'));
smoke_assert(str_contains((string) file_get_contents($root . '/app/Repositories/SyncRunRepository.php'), 'interruptStaleRunning'));
smoke_assert(str_contains((string) file_get_contents($root . '/app/Repositories/ConversionSyncRunRepository.php'), 'interruptStaleRunning'));
smoke_assert(str_contains((string) file_get_contents($root . '/app/Repositories/ConversionSyncRunRepository.php'), 'DELETE FROM conversion_sync_runs'));
smoke_assert(str_contains((string) file_get_contents($root . '/bin/sync-conversions.php'), 'prune(30)'));
smoke_assert(str_contains((string) file_get_contents($root . '/docs/CRON_AND_SYNC.md'), 'memory_limit=256M'));
smoke_assert(str_contains((string) file_get_contents($root . '/docs/CRON_AND_SYNC.md'), 'sync-conversions.php cam4'));
smoke_assert(str_contains((string) file_get_contents($root . '/docs/CONVERSION_TRACKING.md'), 'older than 30 days'));
$rootHtaccessSource = (string) file_get_contents($root . '/.htaccess');
smoke_assert(str_contains($rootHtaccessSource, 'RewriteCond %{HTTPS} !=on'));
smoke_assert(str_contains($rootHtaccessSource, 'localhost|127\\.0\\.0\\.1'));
smoke_assert(str_contains($rootHtaccessSource, '[R=301,L]'));
smoke_assert(str_contains((string) file_get_contents($root . '/docs/DEPLOYMENT.md'), 'redirects non-local HTTP requests to HTTPS'));
smoke_assert(!str_contains((string) file_get_contents($root . '/docs/DEPLOYMENT.md'), '## Backups'));
smoke_assert(str_contains((string) file_get_contents($root . '/templates/model.php'), '$tagUrl((string) $tag)'));
smoke_assert(!str_contains((string) file_get_contents($root . '/templates/model.php'), "footer.environment"));
smoke_assert(!str_contains((string) file_get_contents($root . '/templates/home.php'), "footer.environment"));
smoke_assert(str_contains((string) file_get_contents($root . '/templates/admin.php'), 'admin-version-footer'));
smoke_assert(str_contains((string) file_get_contents($root . '/templates/admin.php'), 'https://livecamforge.com/'));
foreach (['home.php', 'model.php', 'recruitment.php', 'webmaster-recruitment.php'] as $publicTemplate) {
    $publicTemplateContents = (string) file_get_contents($root . '/templates/' . $publicTemplate);
    smoke_assert(!str_contains($publicTemplateContents, "site_name'] . ' ' . \$config->get('version')"));
}


$recruitmentTemplateSource = (string) file_get_contents($root . '/templates/recruitment.php');
$webmasterRecruitmentTemplateSource = (string) file_get_contents($root . '/templates/webmaster-recruitment.php');
$adminLandingsSource = (string) file_get_contents($root . '/templates/admin-landings.php');
$publicIndexSource = (string) file_get_contents($root . '/public/index.php');
smoke_assert(is_file($root . '/templates/webmaster-recruitment.php'));
smoke_assert(str_contains($rootHtaccessSource, '^for-webmasters/?$'));
smoke_assert(str_contains($publicIndexSource, "route'] ?? '') === 'webmaster-recruitment'"));
smoke_assert(str_contains($publicIndexSource, "path('recruitment-go.php')"));
smoke_assert(str_contains($adminLandingsSource, 'save_webmaster_recruitment'));
smoke_assert(str_contains($adminLandingsSource, 'webmaster_recruitment_cta_url'));
smoke_assert(str_contains($adminLandingsSource, 'admin.landings.call_to_action'));
smoke_assert(str_contains($adminLandingsSource, 'webmaster_cta_editor_hint'));
smoke_assert(str_contains($webmasterRecruitmentTemplateSource, 'preview_cta_missing_url'));
smoke_assert(str_contains($webmasterRecruitmentTemplateSource, 'webmaster-recruitment-final-cta'));
smoke_assert(str_contains($webmasterRecruitmentTemplateSource, "webmaster_recruitment.cta_heading"));
smoke_assert(str_contains((string) file_get_contents($root . '/public/assets/traffic.css'), '.webmaster-recruitment-final-cta'));
smoke_assert(str_contains($adminLandingsSource, 'recruitment_seo_title['));
smoke_assert(str_contains($adminLandingsSource, 'recruitment_faq_question['));
smoke_assert(str_contains($recruitmentTemplateSource, 'FAQPage'));
smoke_assert(str_contains($recruitmentTemplateSource, 'SafeMarkdown::render'));
smoke_assert(str_contains($adminLandingsSource, 'recruitment_eyebrow['));
smoke_assert(str_contains($adminLandingsSource, 'webmaster_recruitment_eyebrow['));
smoke_assert(str_contains($recruitmentTemplateSource, "path('recruitment-go.php')"));
smoke_assert(strpos($recruitmentTemplateSource, '<?php if ($recruitmentBodyHtml') < strpos($recruitmentTemplateSource, 'recruitment-provider-area-final'));
$recruitmentRedirectSource = file_get_contents($root . '/recruitment-go.php');
smoke_assert(is_string($recruitmentRedirectSource));
smoke_assert(str_contains($recruitmentRedirectSource, "\$entry['url']"));
smoke_assert(str_contains($recruitmentRedirectSource, "header('Location: ' . \$destination, true, 302)"));
smoke_assert(str_contains($recruitmentTemplateSource, 'recruitment-grid-count-'));
smoke_assert(str_contains($webmasterRecruitmentTemplateSource, 'target="_blank"'));
smoke_assert($config->get('recruitment.models.eyebrow.en') === 'Performer opportunities');
smoke_assert($config->get('recruitment.webmasters.eyebrow.en') === 'Webmaster resources');
smoke_assert(str_contains($webmasterRecruitmentTemplateSource, 'FAQPage'));
smoke_assert(str_contains($webmasterRecruitmentTemplateSource, 'for-webmasters/'));
smoke_assert($config->get('recruitment.webmasters.enabled') === false);
smoke_assert(trim((string) $config->get('recruitment.webmasters.cta_url', '')) === '');
smoke_assert(str_contains((string) file_get_contents($root . '/templates/sitemap.php'), 'recruitment.webmasters.index'));
smoke_assert(str_contains((string) file_get_contents($root . '/docs/ADMIN_GUIDE.md'), '/for-webmasters/'));

smoke_assert(str_contains((string) file_get_contents($root . '/public/assets/admin-ux.js'), 'enabledSourceCount'));
smoke_assert(str_contains((string) file_get_contents($root . '/app/Repositories/PerformerRepository.php'), 'persisted_hash_chunked'));
smoke_assert(str_contains((string) file_get_contents($root . '/app/Services/SyncPerformers.php'), 'unset($fetchedPerformers)'));
foreach (['locks', 'cache', 'logs', 'branding'] as $storageDirectory) {
    smoke_assert(is_dir($root . '/storage/' . $storageDirectory));
}

$performerRepositorySource = (string) file_get_contents($root . '/app/Repositories/PerformerRepository.php');
smoke_assert(!str_contains($performerRepositorySource, '\'tags_json\' => "IFNULL(tags_json, $null)"'));
smoke_assert(str_contains($performerRepositorySource, '$data[\'tags_json\'] = json_encode($performer->tags, JSON_UNESCAPED_SLASHES);'));
smoke_assert(str_contains($performerRepositorySource, "FORCE INDEX (idx_online_geo_country)"));
smoke_assert(str_contains($performerRepositorySource, "count_strategy"));
smoke_assert(str_contains($performerRepositorySource, "optimizer_text"));
smoke_assert(str_contains($performerRepositorySource, "geo_catalog_text"));
smoke_assert(str_contains((string) file_get_contents($root . '/app/Core/PerformanceProfiler.php'), "count_strategy"));
$settingsRepositorySource = (string) file_get_contents($root . '/app/Repositories/SettingsRepository.php');
smoke_assert(str_contains($settingsRepositorySource, '$ownsTransaction = !$this->pdo->inTransaction();'));
smoke_assert(str_contains($settingsRepositorySource, 'if ($ownsTransaction)'));
$publicIndexSource = (string) file_get_contents($root . '/public/index.php');
smoke_assert(str_contains($publicIndexSource, "unset(\$query['page'], \$query['tag_cursor'], \$query['tag_dir']);"));
smoke_assert(str_contains($publicIndexSource, "\$query['tag'] = \$safeTag;"));
smoke_assert(str_contains($publicIndexSource, 'CatalogReturn::query($_GET)'));
smoke_assert(str_contains($publicIndexSource, 'deferred_tag_window'));
smoke_assert(is_file($root . '/app/Core/TagCursor.php'));
smoke_assert(str_contains($performerRepositorySource, 'onlineByPopularityCursor'));
smoke_assert(str_contains($publicIndexSource, 'tag_cursor_window'));
smoke_assert(str_contains($publicIndexSource, 'TagCursor::decode'));
smoke_assert(str_contains((string) file_get_contents($root . '/app/Core/CatalogReturn.php'), "'tag_cursor'"));
smoke_assert(str_contains($publicIndexSource, "page_tag_window"));
smoke_assert(str_contains($publicIndexSource, '$perPage + 1'));
smoke_assert(str_contains((string) file_get_contents($root . '/templates/home.php'), 'catalog.summary_window'));
smoke_assert(is_file($root . '/database/migrations/024_remove_performer_tag_index.sql'));
smoke_assert(!is_file($root . '/bin/rebuild-tag-index.php'));
smoke_assert(str_contains($publicIndexSource, "preg_match('~^[a-z0-9_/-]{1,80}$~', " . '$requestedTag' . ")"));
smoke_assert(str_contains((string) file_get_contents($root . '/templates/home.php'), 'pattern="#?[A-Za-z0-9_/-]+"'));

smoke_assert($config->get('crakrevenue.page_size') === 100);
smoke_assert($config->withOverrides(['locale' => 'it', 'sync' => ['history_days' => 30]])->get('locale') === 'it');
smoke_assert($config->withOverrides(['sync' => ['history_days' => 30]])->get('sync.allow_empty') === false);
smoke_assert($config->withOverrides(['sync' => ['history_days' => 30]])->get('sync.history_days') === 30);
smoke_assert($config->withOverrides(['catalog' => ['performer_types' => ['t']]])->get('catalog.performer_types') === ['t']);
smoke_assert($config->withOverrides(['livejasmin' => ['categories' => ['couple']]])->get('livejasmin.categories') === ['couple']);
smoke_assert(is_file($root . '/app/Core/OperationalSettings.php'));
$operationalSource = (string) file_get_contents($root . '/app/Core/OperationalSettings.php');
smoke_assert(str_contains($operationalSource, "foreach (['chaturbate', 'livejasmin', 'stripchat', 'crakrevenue'] as \$provider)"));
smoke_assert(str_contains($operationalSource, "'crakrevenue' => ['enabled']"));
smoke_assert(is_file($root . '/templates/admin-configuration.php'));
smoke_assert(is_file($root . '/tests/crakrevenue-diagnostic.php'));
$adminSource = (string) file_get_contents($root . '/admin/index.php');
smoke_assert(str_contains($adminSource, "str_starts_with(\$name, 'crakrevenue_')"));
smoke_assert(str_contains($adminSource, "\$config->get('crakrevenue.postback.enabled', false)"));
smoke_assert(str_contains($adminSource, "\$config->get('crakrevenue.postback.require_secret', true)"));
smoke_assert(str_contains($adminSource, "\$testMode === 'duplicate' && str_starts_with(\$testProvider, 'crakrevenue_')"));
smoke_assert(!str_contains($adminSource, "\$config->get(\$name . '.postback.enabled', false);\n            \$ready = match (\$name)"));
smoke_assert(str_contains((string) file_get_contents($root . '/templates/admin.php'), 'value="duplicate"'));
smoke_assert(str_contains((string) file_get_contents($root . '/templates/admin.php'), "conversion-details"));
foreach (['public/index.php', 'admin/index.php', 'bin/sync.php', 'postback.php'] as $runtimeEntry) {
    smoke_assert(str_contains((string) file_get_contents($root . '/' . $runtimeEntry), 'OperationalSettings'));
}
smoke_assert(str_contains((string) file_get_contents($root . '/install/index.php'), "'setting_key' => 'runtime.configuration'"));
$installerChecks = LiveCamForge\Core\InstallerPreflight::checks($root);
smoke_assert(count($installerChecks) === 5);
smoke_assert(array_column($installerChecks, 'key') === ['php', 'pdo', 'schema', 'config', 'storage']);
smoke_assert(str_contains((string) file_get_contents($root . '/install/index.php'), "name=\"csrf_token\""));
smoke_assert(str_contains((string) file_get_contents($root . '/install/index.php'), "storage/locks/install.lock"));
$installerSource = (string) file_get_contents($root . '/install/index.php');
foreach (['cam4_tune_api_key', 'livejasmin_access_key', 'stripchat_api_key', 'crakrevenue_api_key', 'crakrevenue_token'] as $installerSecretField) {
    smoke_assert(str_contains($installerSource, "'" . $installerSecretField . "' => '',"));
    smoke_assert(!str_contains($installerSource, "'" . $installerSecretField . "' => \$_POST"));
}
smoke_assert(str_contains($installerSource, "\$_POST['cam4_tune_api_key'] ?? ''"));
smoke_assert(str_contains($installerSource, 'Migrator::run($pdo'));
smoke_assert(str_contains($installerSource, 'name="providers[]"'));
smoke_assert(str_contains($installerSource, "'catalog' => ['mode' => count(\$selectedProviders) > 1 ? 'combined' : 'single']"));
smoke_assert(str_contains($installerSource, "'catalog.mode' => \$initialCatalogMode"));
smoke_assert(str_contains($installerSource, 'DateTimeZone::listIdentifiers()'));
smoke_assert(str_contains($installerSource, 'data-provider-config="crakrevenue"'));
smoke_assert(str_contains($installerSource, 'minlength="12"'));
smoke_assert(str_contains($installerSource, 'AdminPasswordPolicy::isWeak'));
smoke_assert(str_contains($installerSource, 'password-strength-fill'));
smoke_assert(str_contains($installerSource, "'seo' => ['base_url' => \$baseUrl]"));
smoke_assert(!str_contains((string) file_get_contents($root . '/templates/admin-provider-configuration.php'), 'save_provider_configuration'));
smoke_assert(str_contains((string) file_get_contents($root . '/templates/admin-provider-configuration.php'), 'chaturbate_postback_validation_salt'));
smoke_assert(str_contains((string) file_get_contents($root . '/templates/admin-provider-configuration.php'), 'crakrevenue_postback_secret'));
smoke_assert(str_contains((string) file_get_contents($root . '/admin/index.php'), 'saveProviderConfiguration($_POST)'));
smoke_assert(str_contains((string) file_get_contents($root . '/admin/index.php'), "save_integrations_all"));
smoke_assert($config->get('stripchat.player.autoplay') === 'all');
$providerConfigTemplate = (string) file_get_contents($root . '/templates/admin-provider-configuration.php');
smoke_assert(str_contains($providerConfigTemplate, 'name="stripchat_autoplay"'));
smoke_assert(str_contains($providerConfigTemplate, 'name="bongacams_detect_public_ip"'));
smoke_assert(str_contains($providerConfigTemplate, 'name="livejasmin_categories[]"'));
smoke_assert(str_contains($providerConfigTemplate, 'value="test_crakrevenue_access"'));
smoke_assert(str_contains($providerConfigTemplate, 'name="stripchat_postback_enabled"'));
smoke_assert(str_contains($providerConfigTemplate, '?provider=stripchat'));
smoke_assert(str_contains($providerConfigTemplate, 'admin.configuration.provider_player_mode_hint'));
$operationalTemplate = (string) file_get_contents($root . '/templates/admin-configuration.php');
smoke_assert(!str_contains($operationalTemplate, "admin.configuration.provider_options"));
smoke_assert(!str_contains($operationalTemplate, "admin.configuration.crakrevenue_test"));
smoke_assert(str_contains($operationalTemplate, 'value="save_integrations_all"'));
smoke_assert(!str_contains($operationalTemplate, 'name="locale"'));
smoke_assert(!str_contains($operationalTemplate, 'name="recruitment_enabled"'));
smoke_assert(str_contains($operationalTemplate, 'id="catalog-sync"'));
smoke_assert(str_contains($operationalTemplate, 'id="player-media"'));
smoke_assert(str_contains($operationalTemplate, 'id="data-policies"'));
smoke_assert(!str_contains($operationalTemplate, 'admin.configuration.postbacks_intro'));
$catalogTemplate = (string) file_get_contents($root . '/templates/admin.php');
smoke_assert(str_contains($catalogTemplate, 'value="save_catalog_all"'));
smoke_assert(str_contains($catalogTemplate, 'name="locale"'));
smoke_assert(str_contains($catalogTemplate, 'admin.catalog_settings.primary_provider_fallback'));
smoke_assert(str_contains($catalogTemplate, 'admin.conversions.testing_tools'));
smoke_assert(str_contains($catalogTemplate, 'data-responsive-preview-open'));
smoke_assert(str_contains($catalogTemplate, 'data-modal-preview-device="mobile"'));
smoke_assert(str_contains($operationalTemplate, 'data-integration-panel="providers"'));
smoke_assert(str_contains($operationalTemplate, 'admin.configuration.advanced'));
smoke_assert(str_contains($catalogTemplate, 'placeholder="lcf_…"'));
smoke_assert(!str_contains($catalogTemplate, 'placeholder="ce_…"'));
smoke_assert(str_contains((string) file_get_contents($root . '/templates/admin-landings.php'), 'value="save_recruitment"'));
smoke_assert(str_contains((string) file_get_contents($root . '/templates/admin-landings.php'), 'edit=recruitment'));
$landingAdminSource = (string) file_get_contents($root . '/templates/admin-landings.php');
smoke_assert(str_contains($landingAdminSource, 'data-localized-editor'));
smoke_assert(str_contains($landingAdminSource, 'recruitment_seo_title['));
smoke_assert(str_contains($landingAdminSource, 'recruitment_title['));
smoke_assert(str_contains($landingAdminSource, 'recruitment-provider-fieldset'));
$appearanceSource = (string) file_get_contents($root . '/app/Core/AppearanceSettings.php');
smoke_assert(str_contains($appearanceSource, 'localizedBoundedValue'));
smoke_assert(str_contains($catalogTemplate, 'hero_title_'));
smoke_assert(str_contains($catalogTemplate, 'localized-language-tabs'));
smoke_assert(str_contains((string) file_get_contents($root . '/templates/recruitment.php'), '$translator->fallbackLocale()') || str_contains((string) file_get_contents($root . '/templates/recruitment.php'), "fallback_locale"));
smoke_assert(is_file($root . '/public/assets/admin-ux.js'));
smoke_assert(!str_contains((string) file_get_contents($root . '/templates/admin-catalog-sources.php'), 'save_catalog_sources'));

$localConfigTestRoot = sys_get_temp_dir() . '/livecamforge-local-config-' . bin2hex(random_bytes(6));
mkdir($localConfigTestRoot . '/config', 0777, true);
file_put_contents($localConfigTestRoot . '/config/local.php', "<?php\nreturn " . var_export([
    'database' => ['name' => 'preserve_me', 'password' => 'db_secret'],
    'seo' => ['base_url' => 'https://old.example.test/subdir'],
    'chaturbate' => ['wm' => 'OLD', 'postback' => ['validation_salt' => 'old_salt', 'require_checksum' => true]],
    'cam4' => ['affiliate_id' => 1, 'tune' => ['network_id' => 'cam4com', 'api_key' => 'old_tune']],
], true) . ";\n");
$localManager = new LiveCamForge\Core\LocalConfigManager($localConfigTestRoot);
smoke_assert($localManager->writable() === true);
$localManager->saveProviderConfiguration([
    'seo_base_url' => 'https://new.example.test/livecamforge/',
    'chaturbate_wm' => 'NEWCODE',
    'chaturbate_postback_validation_salt' => '', // preserve write-only secret
    'bongacams_campaign_id' => '123',
    'bongacams_client_ip' => '',
    'cam4_affiliate_id' => '12345',
    'cam4_tune_network_id' => 'cam4com',
    'cam4_tune_api_key' => 'new_tune_secret',
    'livejasmin_ps_id' => '',
    'livejasmin_access_key' => '',
    'livejasmin_postback_secret' => '',
    'stripchat_user_id' => '',
    'stripchat_api_key' => '',
    'stripchat_postback_secret' => '',
    'crakrevenue_api_key' => '',
    'crakrevenue_token' => '',
    'crakrevenue_postback_secret' => '',
]);
$updatedLocal = require $localConfigTestRoot . '/config/local.php';
smoke_assert($updatedLocal['database']['name'] === 'preserve_me');
smoke_assert($updatedLocal['database']['password'] === 'db_secret');
smoke_assert($updatedLocal['seo']['base_url'] === 'https://new.example.test/livecamforge');
smoke_assert($updatedLocal['chaturbate']['wm'] === 'NEWCODE');
smoke_assert($updatedLocal['chaturbate']['postback']['validation_salt'] === 'old_salt');
smoke_assert($updatedLocal['cam4']['affiliate_id'] === 12345);
smoke_assert($updatedLocal['cam4']['tune']['api_key'] === 'new_tune_secret');
@unlink($localConfigTestRoot . '/config/local.php');
@rmdir($localConfigTestRoot . '/config');
@rmdir($localConfigTestRoot);
smoke_assert(!str_contains((string) file_get_contents($root . '/templates/partials/brand.php'), 'brand-version'));
smoke_assert(!str_contains((string) file_get_contents($root . '/templates/partials/brand.php'), '0.8'));
smoke_assert($italian->fallbackLocale() === 'en');
$availableLanguages = $english->available();
smoke_assert(isset($availableLanguages['en'], $availableLanguages['it']));
smoke_assert(LiveCamForge\Core\SafeMarkdown::render("## Useful\n\nA **safe** paragraph.") === "<h2>Useful</h2>\n<p>A <strong>safe</strong> paragraph.</p>");
smoke_assert(!str_contains(LiveCamForge\Core\SafeMarkdown::render('<script>alert(1)</script>'), '<script>'));
smoke_assert(LiveCamForge\Core\SafeMarkdown::interpolate('{site_name}: {result_count}', [
    'site_name' => 'LiveCamForge', 'result_count' => 12,
]) === 'LiveCamForge: 12');
$managedLandings = LiveCamForge\Core\TrafficLanding::enabledDefinitions([
    'custom-page' => [
        'enabled' => true,
        'index' => true,
        'show_in_navigation' => false,
        'content' => [
            'en' => ['title' => 'English title', 'description' => 'English description', 'intro' => 'English intro', 'body' => 'English body', 'faq' => []],
            'it' => ['title' => 'Titolo italiano', 'description' => 'Descrizione italiana', 'intro' => 'Introduzione italiana', 'body' => 'Corpo italiano', 'faq' => [['question' => 'Domanda?', 'answer' => 'Risposta.']]],
        ],
        'filters' => ['gender' => 'f'],
    ],
], $italian);
smoke_assert($managedLandings['custom-page']['title'] === 'Titolo italiano');
smoke_assert($managedLandings['custom-page']['body'] === 'Corpo italiano');
smoke_assert($managedLandings['custom-page']['show_in_navigation'] === false);
smoke_assert($managedLandings['custom-page']['faq'][0]['answer'] === 'Risposta.');
$fallbackLanding = LiveCamForge\Core\TrafficLanding::enabledDefinitions([
    'fallback-test' => [
        'enabled' => true,
        'content' => ['it' => ['title' => 'Titolo di fallback']],
    ],
], $frenchWithItalianFallback);
smoke_assert($fallbackLanding['fallback-test']['title'] === 'Titolo di fallback');
foreach (['chaturbate', 'bongacams', 'livejasmin', 'future-provider'] as $policyProvider) {
    $policy = LiveCamForge\Core\ProviderPolicy::for($config, $policyProvider);
    smoke_assert($policy->offlineRetention === false);
    smoke_assert($policy->offlineRetentionDays === 0);
    smoke_assert($policy->indexPerformerPages === false);
    smoke_assert($policy->includePerformersInSitemap === false);
    smoke_assert($policy->cacheImages === false);
}
$retentionPolicy = LiveCamForge\Core\ProviderPolicy::for(new LiveCamForge\Core\Config([
    'provider_policies' => [
        'default' => ['offline_retention' => false, 'cache_images' => false],
        'example' => [
            'offline_retention' => true,
            'offline_retention_days' => 30,
            'index_performer_pages' => true,
            'include_performers_in_sitemap' => true,
            'cache_images' => true,
        ],
    ],
]), 'example');
smoke_assert($retentionPolicy->offlineRetention === true);
smoke_assert($retentionPolicy->offlineRetentionDays === 30);
smoke_assert($retentionPolicy->indexPerformerPages === true);
smoke_assert($retentionPolicy->includePerformersInSitemap === true);
smoke_assert($retentionPolicy->cacheImages === true);
$stripchatPolicy = LiveCamForge\Core\ProviderPolicy::for(new LiveCamForge\Core\Config([
    'provider_policies' => [
        'default' => ['offline_retention' => false, 'offline_retention_days' => 0, 'cache_images' => true],
        'stripchat' => ['offline_retention' => false, 'offline_retention_days' => 365, 'cache_images' => true],
    ],
]), 'stripchat');
smoke_assert($stripchatPolicy->offlineRetention === true);
smoke_assert($stripchatPolicy->offlineRetentionDays === 30);
smoke_assert($stripchatPolicy->cacheImages === false);
smoke_assert(count(LiveCamForge\Core\TrafficLanding::enabled($config, $english)) === 7);
smoke_assert(LiveCamForge\Core\TrafficLanding::find($config, $english, 'new-models')['filters']['new_only'] === true);
$seoLanding = LiveCamForge\Core\TrafficLanding::find($config, $english, 'live-cams');
smoke_assert($seoLanding['heading'] === 'Live cams online now');
smoke_assert($seoLanding['body'] !== '');
smoke_assert(count($seoLanding['faq']) >= 2);
$countryLanding = LiveCamForge\Core\TrafficLanding::enabledDefinitions([
    'italy' => [
        'enabled' => true,
        'title' => ['en' => 'Italian cams'],
        'heading' => ['en' => 'Italian live cams'],
        'filters' => ['country' => 'IT', 'sort' => 'popular'],
    ],
], $english)['italy'];
smoke_assert(($countryLanding['filters']['country'] ?? '') === 'IT');
smoke_assert($countryLanding['heading'] === 'Italian live cams');
smoke_assert(str_contains((string) file_get_contents($root . '/templates/home.php'), "activeLanding['heading']"));
smoke_assert(str_contains((string) file_get_contents($root . '/templates/admin-landings.php'), 'data-seo-preview'));
smoke_assert(str_contains((string) file_get_contents($root . '/templates/admin-landings.php'), 'heading_'));
$testSiteUrl = new LiveCamForge\Core\SiteUrl(new LiveCamForge\Core\Config(['seo' => ['base_url' => 'https://example.com/camsite']]), []);
smoke_assert($testSiteUrl->landing('new-models') === '/camsite/cams/new-models/');
smoke_assert($testSiteUrl->model('chaturbate', 'demo_user') === '/camsite/model/chaturbate/demo_user/');
smoke_assert(str_contains((string) file_get_contents($root . '/.htaccess'), 'sitemap\\.xml'));
smoke_assert(str_contains((string) file_get_contents($root . '/database/migrations/011_add_traffic_source.sql'), 'source_page'));
smoke_assert($config->get('chaturbate.postback.enabled') === false);
smoke_assert($config->get('chaturbate.postback.require_checksum') === true);
smoke_assert($config->get('livejasmin.postback.enabled') === false);
smoke_assert($config->get('livejasmin.postback.require_secret') === true);
smoke_assert(str_contains(
    (string) file_get_contents($root . '/templates/model.php'),
    'sandbox="allow-scripts allow-same-origin allow-forms allow-popups allow-popups-to-escape-sandbox"'
));
smoke_assert(str_contains(
    (string) file_get_contents($root . '/templates/provider-widget.php'),
    "element.style.setProperty('width', '100%', 'important')"
));
smoke_assert(str_contains(
    (string) file_get_contents($root . '/templates/provider-widget.php'),
    'startWidgetWhenSized'
));
smoke_assert(str_contains(
    (string) file_get_contents($root . '/templates/provider-widget.php'),
    '<div id="object_container" style="width:100%;height:100%"></div>'
));
smoke_assert(LiveCamForge\Core\AppearanceSettings::fontNames() === ['system', 'modern', 'rounded', 'serif']);
smoke_assert(array_keys(LiveCamForge\Core\AppearanceSettings::themePresets()) === ['livecamforge', 'midnight', 'neon', 'velvet', 'ocean', 'crimson', 'luxury_gold', 'clean_light']);
smoke_assert(array_keys(LiveCamForge\Core\AppearanceSettings::cardStyles()) === ['default', 'rounded', 'compact', 'minimal']);
$defaultTheme = LiveCamForge\Core\AppearanceSettings::themePresets()['livecamforge'];
smoke_assert(LiveCamForge\Core\AppearanceSettings::detectPreset($defaultTheme['colors'], $defaultTheme['font']) === 'livecamforge');
$customColors = $defaultTheme['colors'];
$customColors['primary'] = '#123456';
smoke_assert(LiveCamForge\Core\AppearanceSettings::detectPreset($customColors, $defaultTheme['font']) === 'custom');
smoke_assert(str_contains((string) file_get_contents($root . '/templates/admin.php'), 'data-theme-preset-card'));
smoke_assert(str_contains((string) file_get_contents($root . '/public/assets/appearance-preview.js'), 'syncPresetState'));
smoke_assert(LiveCamForge\Core\CatalogReturn::query([
    'q' => 'aurora',
    'provider' => 'chaturbate',
    'gender' => 'f',
    'country' => 'IT',
    'page' => '3',
]) === 'q=aurora&provider=chaturbate&gender=f&country=IT&page=3');
smoke_assert(LiveCamForge\Core\CatalogReturn::query([
    'model' => 'aurora',
    'return' => 'q=luna&gender=f&page=2&redirect=https%3A%2F%2Fevil.example',
]) === 'q=luna&gender=f&page=2');
smoke_assert(LiveCamForge\Core\CatalogReturn::query([
    'return' => 'q%5B%5D=invalid&tag=italian',
]) === 'tag=italian');
smoke_assert(LiveCamForge\Core\CatalogReturn::url(
    '/camsite/cams/live-cams/',
    'gender=f&page=3'
) === '/camsite/cams/live-cams/?gender=f&page=3');
smoke_assert(LiveCamForge\Core\CatalogReturn::url('/camsite/', '') === '/camsite/');
smoke_assert(LiveCamForge\Core\PerformerCountry::normalize('it') === 'IT');
smoke_assert(LiveCamForge\Core\PerformerCountry::normalize('ROU') === 'RO');
smoke_assert(LiveCamForge\Core\PerformerCountry::normalize('Colombia') === 'CO');
smoke_assert(LiveCamForge\Core\PerformerCountry::normalize('unknown') === null);
smoke_assert(LiveCamForge\Core\PerformerCountry::label('IT', 'it') === 'Italia');
smoke_assert(LiveCamForge\Core\PerformerCountry::label('US', 'en') === 'United States');
smoke_assert(LiveCamForge\Core\PerformerCountry::label('PH', 'it') === 'Filippine');
smoke_assert(LiveCamForge\Core\PerformerCountry::label('IT', 'fr') !== 'IT');
smoke_assert($config->get('admin.enabled') === true);
smoke_assert($config->get('sync.allow_empty') === false);
smoke_assert($config->get('sync.history_days') === 7);
smoke_assert($config->get('catalog.new_days') === 7);
smoke_assert(LiveCamForge\Core\PerformerTypes::fromConfig($config) === ['f', 'm', 't', 'c']);
smoke_assert(LiveCamForge\Core\PerformerTypes::normalize(['couples', 'women', 'women']) === ['f', 'c']);
smoke_assert(LiveCamForge\Core\PerformerTypes::fromConfig(new LiveCamForge\Core\Config([
    'catalog' => ['performer_types' => ['m', 't']],
])) === ['m', 't']);
smoke_assert(LiveCamForge\Core\PerformerTypes::accepts('t', ['m', 't']) === true);
smoke_assert(LiveCamForge\Core\PerformerTypes::accepts('f', ['m', 't']) === false);
smoke_assert(LiveCamForge\Core\NewnessStrategy::values() === ['automatic', 'provider', 'first_seen']);
smoke_assert(LiveCamForge\Core\NewnessStrategy::for($config, 'chaturbate') === 'automatic');
smoke_assert(LiveCamForge\Core\NewnessStrategy::for(new LiveCamForge\Core\Config([
    'catalog' => ['new_strategies' => ['default' => 'first_seen', 'chaturbate' => 'provider']],
]), 'chaturbate') === 'provider');
smoke_assert(LiveCamForge\Core\NewnessStrategy::for(new LiveCamForge\Core\Config([
    'catalog' => ['new_strategies' => ['default' => 'first_seen']],
]), 'future-provider') === 'first_seen');
$repositoryWithoutDatabase = (new ReflectionClass(LiveCamForge\Repositories\PerformerRepository::class))->newInstanceWithoutConstructor();
$newnessFilter = new ReflectionMethod($repositoryWithoutDatabase, 'newnessFilterSql');
$automaticParams = [];
$automaticSql = $newnessFilter->invokeArgs($repositoryWithoutDatabase, [[
    'provider' => 'chaturbate', 'new_strategies' => ['chaturbate' => 'automatic'],
], &$automaticParams, 7]);
smoke_assert(str_contains($automaticSql, 'provider_is_new = 1'));
smoke_assert(str_contains($automaticSql, 'provider_is_new IS NULL'));
smoke_assert($automaticParams['new_provider_0'] === 'chaturbate');
$providerParams = [];
$providerSql = $newnessFilter->invokeArgs($repositoryWithoutDatabase, [[
    'provider' => 'chaturbate', 'new_strategies' => ['chaturbate' => 'provider'],
], &$providerParams, 7]);
smoke_assert(str_contains($providerSql, 'provider_is_new = 1'));
smoke_assert(!str_contains($providerSql, 'provider_is_new IS NULL'));
$firstSeenParams = [];
$firstSeenSql = $newnessFilter->invokeArgs($repositoryWithoutDatabase, [[
    'provider' => 'bongacams', 'new_strategies' => ['bongacams' => 'first_seen'],
], &$firstSeenParams, 7]);
smoke_assert(str_contains($firstSeenSql, 'created_at >= DATE_SUB'));
smoke_assert(!str_contains($firstSeenSql, 'provider_is_new'));
smoke_assert($config->get('geo.source') === 'auto');
$cloudflareGeo = LiveCamForge\Core\VisitorGeo::detect(new LiveCamForge\Core\Config([
    'debug' => false,
    'geo' => ['source' => 'cloudflare'],
]), [
    'HTTP_CF_IPCOUNTRY' => 'US',
    'HTTP_CF_REGION_CODE' => 'NY',
    'HTTP_ACCEPT_LANGUAGE' => 'it-IT,it;q=0.9,en;q=0.8',
]);
smoke_assert($cloudflareGeo->known() === true);
smoke_assert($cloudflareGeo->complete() === true);
smoke_assert($cloudflareGeo->restrictionCodes() === ['US', 'US:NY', 'LANG:IT', 'LANG:EN']);
$incompleteUsGeo = LiveCamForge\Core\VisitorGeo::detect(new LiveCamForge\Core\Config([
    'debug' => false,
    'geo' => ['source' => 'cloudflare'],
]), ['HTTP_CF_IPCOUNTRY' => 'US']);
smoke_assert($incompleteUsGeo->known() === true);
smoke_assert($incompleteUsGeo->complete() === false);
$missingRegionGeo = LiveCamForge\Core\VisitorGeo::detect(new LiveCamForge\Core\Config([
    'debug' => false,
    'geo' => ['source' => 'cloudflare'],
]), [
    'HTTP_CF_IPCOUNTRY' => 'US',
    'HTTP_ACCEPT_LANGUAGE' => 'en-US,en;q=0.9',
]);
smoke_assert($missingRegionGeo->known() === true);
smoke_assert($missingRegionGeo->complete() === false);
$missingLanguageGeo = LiveCamForge\Core\VisitorGeo::detect(new LiveCamForge\Core\Config([
    'debug' => false,
    'geo' => ['source' => 'cloudflare'],
]), [
    'HTTP_CF_IPCOUNTRY' => 'IT',
    'HTTP_CF_REGION_CODE' => '62',
]);
smoke_assert($missingLanguageGeo->known() === true);
smoke_assert($missingLanguageGeo->complete() === false);
smoke_assert(LiveCamForge\Core\VisitorGeo::normalizeBlock('UK') === 'GB');
smoke_assert(LiveCamForge\Core\VisitorGeo::normalizeBlock('us:ny') === 'US:NY');
smoke_assert(LiveCamForge\Core\VisitorGeo::normalizeBlock('it:62') === 'IT:62');
smoke_assert(LiveCamForge\Core\VisitorGeo::normalizeLanguageBlock('pt-BR') === 'LANG:PT');
smoke_assert(LiveCamForge\Providers\ProviderFactory::enabledNames($config) === ['demo']);
smoke_assert(array_diff([
    'stripchat',
    'cam4',
    'crakrevenue_mfc',
    'crakrevenue_streamate',
    'crakrevenue_chaturbate',
    'crakrevenue_awempire',
    'crakrevenue_stripchat',
    'crakrevenue_imlive',
    'crakrevenue_bongacash',
], LiveCamForge\Providers\ProviderFactory::availableNames()) === []);
smoke_assert(LiveCamForge\Providers\ProviderFactory::affiliateRouteGroups()['stripchat']['options'] === [
    'stripchat', 'crakrevenue_stripchat',
]);
smoke_assert(LiveCamForge\Providers\ProviderFactory::affiliateRouteGroups()['chaturbate']['options'] === [
    'chaturbate', 'crakrevenue_chaturbate',
]);
smoke_assert(LiveCamForge\Providers\ProviderFactory::affiliateRouteGroups()['livejasmin']['options'] === [
    'livejasmin', 'crakrevenue_awempire',
]);
smoke_assert(LiveCamForge\Providers\ProviderFactory::publicDisplayName('chaturbate', $config, $root) === 'Chaturbate');
smoke_assert(LiveCamForge\Providers\ProviderFactory::publicDisplayName('crakrevenue_chaturbate', $config, $root) === 'Chaturbate');
smoke_assert(LiveCamForge\Providers\ProviderFactory::publicDisplayName('livejasmin', $config, $root) === 'LiveJasmin');
smoke_assert(LiveCamForge\Providers\ProviderFactory::publicDisplayName('crakrevenue_awempire', $config, $root) === 'LiveJasmin');
smoke_assert(LiveCamForge\Providers\ProviderFactory::publicDisplayName('stripchat', $config, $root) === 'Stripchat');
smoke_assert(LiveCamForge\Providers\ProviderFactory::publicDisplayName('crakrevenue_stripchat', $config, $root) === 'Stripchat');
smoke_assert(LiveCamForge\Providers\ProviderFactory::publicDisplayName('crakrevenue_streamate', $config, $root) === 'Jerkmate');
smoke_assert(LiveCamForge\Providers\ProviderFactory::publicDisplayName('bongacams', $config, $root) === 'BongaCams');
smoke_assert(LiveCamForge\Providers\ProviderFactory::publicDisplayName('cam4', $config, $root) === 'CAM4');
smoke_assert(LiveCamForge\Providers\ProviderFactory::publicDisplayName('crakrevenue_bongacash', $config, $root) === 'BongaCams');
smoke_assert(LiveCamForge\Providers\ProviderFactory::make('cam4', $config, $root)->displayName() === 'CAM4');
smoke_assert(LiveCamForge\Providers\ProviderFactory::make('stripchat', $config, $root)->displayName() === 'Stripchat');
smoke_assert(LiveCamForge\Providers\ProviderFactory::make('crakrevenue_stripchat', $config, $root)->displayName() === 'Stripchat via CrakRevenue');
smoke_assert(LiveCamForge\Providers\ProviderFactory::make('crakrevenue_streamate', $config, $root)->displayName() === 'Jerkmate via CrakRevenue');
smoke_assert(LiveCamForge\Providers\ProviderFactory::make('crakrevenue_bongacash', $config, $root)->displayName() === 'BongaCams via CrakRevenue');
smoke_assert(LiveCamForge\Providers\ProviderFactory::make('crakrevenue_awempire', $config, $root)->displayName() === 'LiveJasmin via CrakRevenue');
smoke_assert(LiveCamForge\Providers\CrakRevenue\CrakRevenueClient::BRANDS === [
    'mfc', 'streamate', 'chaturbate', 'bongacash', 'awempire', 'stripchat', 'imlive',
]);
$multiProviderConfig = new LiveCamForge\Core\Config([
    'provider' => 'chaturbate',
    'providers' => ['enabled' => ['demo', 'chaturbate', 'demo']],
]);
smoke_assert(LiveCamForge\Providers\ProviderFactory::enabledNames($multiProviderConfig) === ['chaturbate', 'demo']);
smoke_assert(LiveCamForge\Providers\ProviderFactory::isEnabled('demo', $multiProviderConfig) === true);
$conflictingRouteConfig = new LiveCamForge\Core\Config([
    'provider' => 'stripchat',
    'providers' => ['enabled' => ['stripchat', 'crakrevenue_stripchat', 'demo']],
]);
smoke_assert(LiveCamForge\Providers\ProviderFactory::enabledNames($conflictingRouteConfig) === ['stripchat', 'demo']);
$conflictingChaturbateRouteConfig = new LiveCamForge\Core\Config([
    'provider' => 'chaturbate',
    'providers' => ['enabled' => ['crakrevenue_chaturbate', 'demo']],
]);
smoke_assert(LiveCamForge\Providers\ProviderFactory::enabledNames($conflictingChaturbateRouteConfig) === ['chaturbate', 'demo']);
smoke_assert($config->get('player.aspect_ratio_width') === 16);
smoke_assert($config->get('player.aspect_ratio_height') === 9);
smoke_assert($config->get('rooms.block_non_public') === true);
smoke_assert(count($performers) === 4);
smoke_assert($performers[0] instanceof LiveCamForge\Models\Performer);
smoke_assert($performers[0]->provider === 'demo');
smoke_assert($performers[0]->embedUrl === null);
smoke_assert($performers[0]->roomStatus === 'public');
smoke_assert($performers[0]->providerNew === true);
smoke_assert($performers[0]->countryCode === 'IT');
$syncReflection = new ReflectionClass(LiveCamForge\Services\SyncPerformers::class);
$syncWithoutDatabase = $syncReflection->newInstanceWithoutConstructor();
$syncProviderProperty = $syncReflection->getProperty('provider');
$syncProviderProperty->setValue($syncWithoutDatabase, $provider);
$normalizePopularity = $syncReflection->getMethod('normalizePopularity');
$rankedDemoPerformers = $normalizePopularity->invoke($syncWithoutDatabase, $performers);
smoke_assert($rankedDemoPerformers[0]->popularityScore === 1.0);
smoke_assert($rankedDemoPerformers[3]->popularityScore === 0.0);
$applySortScores = $syncReflection->getMethod('applySortScores');
$sortedDemoPerformers = $applySortScores->invoke($syncWithoutDatabase, $rankedDemoPerformers);
smoke_assert($sortedDemoPerformers[0]->watchSortScore === 8500000000343000000);
smoke_assert($sortedDemoPerformers[3]->watchSortScore === 8500000000096000000);
smoke_assert($sortedDemoPerformers[0]->providerSortScore === 1030000005000000342);
smoke_assert($provider->isEmbedUrlAllowed('https://chaturbate.com/embed/example/') === false);
smoke_assert($provider->isMediaUrlAllowed('https://placehold.co/640x480') === true);
smoke_assert($provider->capabilities()->enabled() === ['age', 'viewers', 'tags', 'media_proxy']);
smoke_assert($english->get('filters.submit') === 'Filter');
smoke_assert($italian->get('filters.submit') === 'Filtra');
smoke_assert($italian->get('performer.viewers', ['count' => 4]) === '4 spettatori');


$cam4 = new LiveCamForge\Providers\Cam4\Cam4Adapter(new LiveCamForge\Core\Config([
    'cam4' => ['affiliate_id' => 12345],
]));
smoke_assert($cam4->capabilities()->enabled() === ['embed', 'room_status', 'age', 'viewers', 'tags', 'media_proxy', 'affiliate_links', 'conversion_polling']);
smoke_assert($cam4->isRoomUrlAllowed('https://offers.cam4tracking.com/aff_c?offer_id=278&aff_id=12345') === true);
smoke_assert($cam4->isRoomUrlAllowed('https://example.com/aff_c?offer_id=278') === false);
smoke_assert($cam4->isEmbedUrlAllowed('https://cam4-hls.xcdnpro.com/live/example/playlist.m3u8') === true);
smoke_assert($cam4->isMediaUrlAllowed('https://snapshots.xcdnpro.com/thumbnails/example') === true);
$cam4Tracked = $cam4->trackedRoomUrl(
    'https://offers.cam4tracking.com/aff_c?offer_id=278&aff_id=12345',
    'lcf_abc123',
    'livecamforge'
);
smoke_assert(str_contains($cam4Tracked, 'aff_sub=lcf_abc123'));
smoke_assert(str_contains($cam4Tracked, 'aff_sub2=livecamforge'));

$adapter = new LiveCamForge\Providers\Chaturbate\ChaturbateAdapter($config);
smoke_assert($adapter->capabilities()->enabled() === ['embed', 'room_status', 'age', 'viewers', 'tags', 'media_proxy', 'affiliate_links', 'postback_tracking']);
smoke_assert($adapter->isEmbedUrlAllowed('https://chaturbate.com/embed/example/') === true);
smoke_assert($adapter->isEmbedUrlAllowed('https://example.com/embed/example/') === false);
smoke_assert($adapter->isMediaUrlAllowed('https://roomimg.stream.highwebmedia.com/ri/example.jpg') === true);
smoke_assert($adapter->isMediaUrlAllowed('https://thumb.live.mmcdn.com/ri/example.jpg') === true);
smoke_assert($adapter->isMediaUrlAllowed('https://example.com/example.jpg') === false);
$trackingAdapter = new LiveCamForge\Providers\Chaturbate\ChaturbateAdapter(new LiveCamForge\Core\Config([
    'chaturbate' => ['postback' => ['enabled' => true]],
]));
$trackedRoomUrl = $trackingAdapter->trackedRoomUrl(
    'https://chaturbate.com/in/?tour=abc&campaign=def&room=aurora_demo',
    'lcf_1234567890abcdef',
    'livecamforge'
);
smoke_assert(str_contains($trackedRoomUrl, 'sid=lcf_1234567890abcdef'));
smoke_assert(str_contains($trackedRoomUrl, 'track=livecamforge'));
smoke_assert(str_contains($trackedRoomUrl, 'room=aurora_demo'));
smoke_assert($adapter->trackedRoomUrl('https://chaturbate.com/in/?room=aurora_demo', 'lcf_123', 'livecamforge') === 'https://chaturbate.com/in/?room=aurora_demo');
smoke_assert(LiveCamForge\Postbacks\ChaturbatePostbackHandler::belongsToTracker('lcf_123', 'livecamforge') === true);
smoke_assert(LiveCamForge\Postbacks\ChaturbatePostbackHandler::belongsToTracker('ce_123', 'livecamforge') === false);
smoke_assert(LiveCamForge\Postbacks\ChaturbatePostbackHandler::belongsToTracker('c_123', 'home') === false);
smoke_assert(LiveCamForge\Postbacks\ChaturbatePostbackHandler::belongsToTracker('', '') === true);
smoke_assert(LiveCamForge\Postbacks\ChaturbatePostbackHandler::tokenAmount(['tokens' => '42']) === 42);
smoke_assert(LiveCamForge\Postbacks\ChaturbatePostbackHandler::tokenAmount(['token' => '7']) === 7);
smoke_assert(LiveCamForge\Postbacks\PostbackHandlerFactory::supports('chaturbate') === true);
smoke_assert(LiveCamForge\Postbacks\PostbackHandlerFactory::supports('livejasmin') === true);
smoke_assert(LiveCamForge\Postbacks\PostbackHandlerFactory::supports('stripchat') === true);
smoke_assert(LiveCamForge\Postbacks\PostbackHandlerFactory::supports('crakrevenue') === true);
smoke_assert(class_exists(LiveCamForge\Postbacks\StripchatPostbackHandler::class));
smoke_assert(LiveCamForge\Postbacks\PostbackHandlerFactory::supports('bongacams') === false);
$extractEmbedUrl = new ReflectionMethod($adapter, 'extractEmbedUrl');
$embedUrl = $extractEmbedUrl->invoke($adapter, [
    'iframe_embed_revshare' => '<iframe src="//chaturbate.com/embed/demo/?campaign=TESTCAMPAIGN&amp;room=aurora_demo"></iframe>',
]);
smoke_assert($embedUrl === 'https://chaturbate.com/embed/demo/?campaign=TESTCAMPAIGN&room=aurora_demo');
smoke_assert($extractEmbedUrl->invoke($adapter, ['iframe_embed_revshare' => '<iframe src="https://example.com/"></iframe>']) === null);
$chaturbatePlayer = $adapter->player(['embed_url' => 'https://chaturbate.com/embed/demo/?campaign=TESTCAMPAIGN&room=aurora_demo']);
smoke_assert($chaturbatePlayer?->mode === LiveCamForge\Providers\ProviderPlayer::MODE_IFRAME);
smoke_assert(str_contains($chaturbatePlayer?->url ?? '', 'embed_video_only=1'));
$chaturbateFull = new LiveCamForge\Providers\Chaturbate\ChaturbateAdapter(new LiveCamForge\Core\Config([
    'chaturbate' => ['player_mode' => 'full_embed'],
]));
$chaturbateFullPlayer = $chaturbateFull->player(['embed_url' => 'https://chaturbate.com/embed/demo/?campaign=TESTCAMPAIGN&room=aurora_demo']);
smoke_assert(!str_contains($chaturbateFullPlayer?->url ?? '', 'embed_video_only=1'));
$normalizeRoomStatus = new ReflectionMethod($adapter, 'normalizeRoomStatus');
smoke_assert($normalizeRoomStatus->invoke($adapter, ['current_show' => 'public']) === 'public');
smoke_assert($normalizeRoomStatus->invoke($adapter, ['current_show' => 'Public Show']) === 'public');
smoke_assert($normalizeRoomStatus->invoke($adapter, ['current_show' => 'private']) === 'private');
smoke_assert($normalizeRoomStatus->invoke($adapter, ['room_status' => 'group_show']) === 'group');
smoke_assert($normalizeRoomStatus->invoke($adapter, ['is_private' => true]) === 'private');
smoke_assert($normalizeRoomStatus->invoke($adapter, []) === 'public');
$normalizeAge = new ReflectionMethod($adapter, 'normalizeAge');
smoke_assert($normalizeAge->invoke($adapter, 18) === 18);
smoke_assert($normalizeAge->invoke($adapter, 98) === 98);
smoke_assert($normalizeAge->invoke($adapter, 99) === null);
smoke_assert($normalizeAge->invoke($adapter, 17) === null);
$chaturbateNewFlag = new ReflectionMethod($adapter, 'newFlag');
smoke_assert($chaturbateNewFlag->invoke($adapter, ['is_new' => true]) === true);
smoke_assert($chaturbateNewFlag->invoke($adapter, ['is_new' => '0']) === false);
smoke_assert($chaturbateNewFlag->invoke($adapter, []) === null);

$factoryProvider = LiveCamForge\Providers\ProviderFactory::make('demo', $config, $root);
smoke_assert($factoryProvider instanceof LiveCamForge\Providers\DemoProvider);

$stripchatConfig = new LiveCamForge\Core\Config([
    'stripchat' => ['user_id' => '12345', 'api_key' => 'not-used-in-smoke'],
]);
$stripchat = new LiveCamForge\Providers\Stripchat\StripchatAdapter($stripchatConfig);
smoke_assert($stripchat->capabilities()->enabled() === ['embed', 'room_status', 'viewers', 'tags', 'affiliate_links', 'offline_fallback', 'geo_restrictions', 'postback_tracking']);
$stripchatPlayer = $stripchat->player(['username' => 'demo_model'], [
    'click_through_url' => 'https://example.com/public/?go=demo_model&provider=stripchat',
]);
smoke_assert($stripchatPlayer?->mode === LiveCamForge\Providers\ProviderPlayer::MODE_SCRIPT);
smoke_assert(str_contains($stripchatPlayer?->url ?? '', 'modelName=demo_model'));
smoke_assert(str_contains($stripchatPlayer?->url ?? '', 'strict=1'));
smoke_assert(str_contains($stripchatPlayer?->url ?? '', 'clickThroughUrl=https%3A%2F%2Fexample.com'));
smoke_assert($stripchat->resolvePlayer($stripchatPlayer)?->mode === LiveCamForge\Providers\ProviderPlayer::MODE_WRAPPED_IFRAME);
smoke_assert($stripchat->isMediaUrlAllowed('https://img.doppiocdn.com/example.jpg') === true);
smoke_assert($stripchat->isMediaUrlAllowed('https://evil.example/example.jpg') === false);
$isDeletedStripchatEndpointAllowed = new ReflectionMethod($stripchat, 'isDeletedEndpointAllowed');
smoke_assert($isDeletedStripchatEndpointAllowed->invoke($stripchat, 'https://go.whitetrafsa.com/app/models-ext/models/deleted') === true);
smoke_assert($isDeletedStripchatEndpointAllowed->invoke($stripchat, 'https://evil.example/app/models-ext/models/deleted') === false);
$trackedStripchatRoom = $stripchat->trackedRoomUrl(
    'https://go.whitetrafsa.com/?path=%2Fdemo_model&userId=12345',
    'lcf_1234567890abcdef',
    'livecamforge'
);
smoke_assert(str_contains($trackedStripchatRoom, 'memberId=lcf_1234567890abcdef'));
$normalizeStripchat = new ReflectionMethod($stripchat, 'normalize');
$normalizedStripchat = $normalizeStripchat->invoke($stripchat, [
    'id' => 123,
    'username' => 'demo_model',
    'tags' => ['girls/brunette', 'couples/anal', 'girls/anal-asian', 'outdoors'],
    'avatarUrl' => 'https://img.doppiocdn.com/avatar.jpg',
    'snapshotUrl' => 'https://static-proxy.strpst.com/snapshot.jpg',
    'clickUrl' => 'https://go.whitetrafsa.com/?path=%2Fdemo_model&userId=12345',
    'viewersCount' => 42,
    'status' => 'public',
    'languages' => ['Italian'],
    'modelsCountry' => 'ITA',
    'geobans' => [
        'blockedCountries' => ['GB'],
        'blockedRegions' => ['IT' => ['62']],
        'blockedLanguages' => ['pt-BR'],
    ],
]);
smoke_assert($normalizedStripchat instanceof LiveCamForge\Models\Performer);
smoke_assert($normalizedStripchat->gender === 'f');
smoke_assert($normalizedStripchat->geoBlocks === ['GB', 'IT:62', 'LANG:PT']);
smoke_assert($normalizedStripchat->countryCode === 'IT');
smoke_assert(in_array('brunette', $normalizedStripchat->tags, true));
smoke_assert(in_array('anal', $normalizedStripchat->tags, true));
smoke_assert(in_array('anal-asian', $normalizedStripchat->tags, true));
smoke_assert(in_array('outdoors', $normalizedStripchat->tags, true));
smoke_assert(!in_array('girls/brunette', $normalizedStripchat->tags, true));
smoke_assert(!in_array('couples/anal', $normalizedStripchat->tags, true));

$crakConfig = new LiveCamForge\Core\Config([
    'crakrevenue' => ['api_key' => 'not-used-in-smoke', 'token' => 'not-used-in-smoke'],
]);
$crakMfc = LiveCamForge\Providers\ProviderFactory::make('crakrevenue_mfc', $crakConfig, $root);
smoke_assert($crakMfc instanceof LiveCamForge\Providers\CrakRevenue\CrakRevenueAdapter);
smoke_assert($crakMfc->isEmbedUrlAllowed('https://suaplf.live/example') === true);
smoke_assert($crakMfc->isEmbedUrlAllowed('https://chaturbate.com/embed/example/') === true);
smoke_assert($crakMfc->isEmbedUrlAllowed('https://edwmcr.com/embed/lfcht?performerid=123') === true);
smoke_assert($crakMfc->isRoomUrlAllowed('https://t.camsk7.com/example') === true);
smoke_assert($crakMfc->isRoomUrlAllowed('https://chaturbate.com/in/?room=example') === true);
smoke_assert($crakMfc->isRoomUrlAllowed('https://ctwmsg.com/example') === true);
smoke_assert($crakMfc->isMediaUrlAllowed('https://img.mfcimg.com/example.jpg') === true);
smoke_assert($crakMfc->isMediaUrlAllowed('https://roomimg.stream.highwebmedia.com/ri/example.jpg') === true);
smoke_assert($crakMfc->isMediaUrlAllowed('https://static.vcmdiawe.com/example.jpg') === true);
smoke_assert($crakMfc->isEmbedUrlAllowed('https://evil.example/example') === false);
$normalizeCrak = new ReflectionMethod($crakMfc, 'normalize');
$normalizedCrak = $normalizeCrak->invoke($crakMfc, [
    'itemId' => 'mfc_123',
    'name' => 'DemoModel',
    'characteristic' => ['genderCode' => 'f', 'age' => 29, 'country' => 'Colombia'],
    'thumbnailUrl' => 'https://img.mfcimg.com/photos/1/avatar.300x300.jpg',
    'iframeFeedURL' => 'https://suaplf.live/mfc?name=DemoModel',
    'roomUrl' => 'https://t.camsk7.com/1/2?model=DemoModel',
    'live' => true,
    'systemScore' => 1,
]);
smoke_assert($normalizedCrak instanceof LiveCamForge\Models\Performer);
smoke_assert($normalizedCrak->provider === 'crakrevenue_mfc');
smoke_assert($normalizedCrak->providerId === 'mfc_123');
smoke_assert($normalizedCrak->age === 29);
smoke_assert($normalizedCrak->countryCode === 'CO');
smoke_assert($normalizedCrak->viewers === null);
smoke_assert($normalizedCrak->popularityScore === 1.0);
$scoredCrak = $normalizedCrak->withSortScores(true);
smoke_assert($scoredCrak->watchSortScore === 4500000000001000000);
smoke_assert($scoredCrak->providerSortScore === 1030000000000000000);
$crakChaturbate = LiveCamForge\Providers\ProviderFactory::make('crakrevenue_chaturbate', $crakConfig, $root);
$crakAwEmpire = LiveCamForge\Providers\ProviderFactory::make('crakrevenue_awempire', $crakConfig, $root);
smoke_assert($crakChaturbate instanceof LiveCamForge\Providers\CrakRevenue\CrakRevenueAdapter);
smoke_assert($crakAwEmpire instanceof LiveCamForge\Providers\CrakRevenue\CrakRevenueAdapter);
smoke_assert(LiveCamForge\Providers\CrakRevenue\CrakRevenueAdapter::brandForProvider('crakrevenue_chaturbate') === 'chaturbate');
smoke_assert(LiveCamForge\Providers\CrakRevenue\CrakRevenueAdapter::brandForProvider('crakrevenue_awempire') === 'awempire');

$bongaConfig = new LiveCamForge\Core\Config([
    'bongacams' => [
        'campaign_id' => 12345,
        'client_ip' => '1.1.1.1',
        'widget_endpoint' => 'https://bngprm.com/promo.php',
        'offline_fallback_values' => [
            'profile' => 'model_profile',
            'homepage' => 'homepage',
        ],
    ],
]);
$bonga = new LiveCamForge\Providers\BongaCams\BongaCamsAdapter($bongaConfig);
smoke_assert($bonga->capabilities()->enabled() === ['embed', 'age', 'viewers', 'tags', 'media_proxy', 'affiliate_links', 'offline_fallback']);
smoke_assert($bonga->isEmbedUrlAllowed('https://bngprm.com/promo.php?c=12345&type=embed_chat') === true);
smoke_assert($bonga->isEmbedUrlAllowed('https://ded7126-edge65.bcvcdn.com/hls/stream_Test/playlist.m3u8') === true);
smoke_assert($bonga->isEmbedUrlAllowed('https://rt.bongacams4.com/chat-popup/Test?c=12345') === true);
smoke_assert($bonga->isEmbedUrlAllowed('https://evil.example/chat-popup/Test?c=12345') === false);
smoke_assert($bonga->isMediaUrlAllowed('https://i.bgicdn.com/live/example.jpg') === true);
smoke_assert($bonga->isRoomUrlAllowed('https://bongacams.com/track?c=12345') === true);
smoke_assert($bonga->isRoomUrlAllowed('https://example.com/track?c=12345') === false);
$bongaStream = 'https://ded7126-edge65.bcvcdn.com/hls/stream_Vikusha/playlist.m3u8';
$bongaPlayer = $bonga->player(['username' => 'Vikusha', 'embed_url' => $bongaStream], ['offline_fallback' => 'profile']);
smoke_assert($bongaPlayer?->mode === LiveCamForge\Providers\ProviderPlayer::MODE_SCRIPT);
smoke_assert($bongaPlayer?->timeoutMs === 12000);
smoke_assert(str_contains($bongaPlayer?->url ?? '', 'models%5B0%5D=Vikusha'));
smoke_assert(str_contains($bongaPlayer?->url ?? '', 'model_offline=model_profile'));
smoke_assert(str_contains($bongaPlayer?->url ?? '', 'stream_only_size=full'));
smoke_assert(str_contains($bongaPlayer?->url ?? '', 'top_model=1'));
smoke_assert($bongaPlayer?->fallbackMode === LiveCamForge\Providers\ProviderPlayer::MODE_HLS);
smoke_assert($bongaPlayer?->fallbackUrl === $bongaStream);
smoke_assert($bongaPlayer?->fallbackTimeoutMs === 12000);
$bongaFull = new LiveCamForge\Providers\BongaCams\BongaCamsAdapter(new LiveCamForge\Core\Config([
    'bongacams' => [
        'campaign_id' => 12345,
        'client_ip' => '1.1.1.1',
        'player_mode' => 'full_embed',
        'widget_endpoint' => 'https://bngprm.com/promo.php',
        'offline_fallback_values' => ['profile' => 'model_profile'],
    ],
]));
$bongaFullPlayer = $bongaFull->player(['username' => 'Vikusha', 'embed_url' => $bongaStream], ['offline_fallback' => 'profile']);
smoke_assert(!str_contains($bongaFullPlayer?->url ?? '', 'stream_only_size=full'));
$normalizeBongaGender = new ReflectionMethod($bonga, 'normalizeGender');
smoke_assert($normalizeBongaGender->invoke($bonga, 'female') === 'f');
smoke_assert($normalizeBongaGender->invoke($bonga, 'couple_f_m') === 'c');
$normalizeBonga = new ReflectionMethod($bonga, 'normalize');
$normalizedBonga = $normalizeBonga->invoke($bonga, [
    'username' => 'country_test',
    'homecountry' => 'Ukraine',
]);
smoke_assert($normalizedBonga->countryCode === 'UA');
$normalizedBongaCyrillic = $normalizeBonga->invoke($bonga, [
    'username' => 'country_test_cyrillic',
    'homecountry' => 'Германия',
]);
smoke_assert($normalizedBongaCyrillic->countryCode === 'DE');
$normalizedBongaInvalid = $normalizeBonga->invoke($bonga, [
    'username' => 'country_test_invalid',
    'homecountry' => 'Planet Earth',
]);
smoke_assert($normalizedBongaInvalid->countryCode === null);
smoke_assert(LiveCamForge\Core\PerformerCountry::normalize('россия') === 'RU');
smoke_assert(LiveCamForge\Core\PerformerCountry::normalize('Europe') === null);
smoke_assert(LiveCamForge\Core\PerformerCountry::normalize('-') === null);
$isPublicIpv4 = new ReflectionMethod($bonga, 'isPublicIpv4');
smoke_assert($isPublicIpv4->invoke($bonga, '1.1.1.1') === true);
smoke_assert($isPublicIpv4->invoke($bonga, '127.0.0.1') === false);
smoke_assert($isPublicIpv4->invoke($bonga, '192.168.1.10') === false);

$liveJasminConfig = new LiveCamForge\Core\Config([
    'livejasmin' => [
        'ps_id' => 'affiliate_test',
        'access_key' => '1234567890abcdef1234567890abcdef',
        'widget_endpoint' => 'https://edwmcr.com/embed/lfcht',
        'stream_only_widget_endpoint' => 'https://edwmcr.com/embed/lf',
        'stream_only_widget_tool' => '202_1',
    ],
]);
$liveJasmin = new LiveCamForge\Providers\LiveJasmin\LiveJasminAdapter($liveJasminConfig);
$liveJasminCategories = new ReflectionMethod($liveJasmin, 'categories');
smoke_assert($liveJasminCategories->invoke($liveJasmin, ['f', 'm', 't', 'c']) === ['girl', 'gay', 'transgender', 'lesbian', 'couple']);
$legacyLiveJasmin = new LiveCamForge\Providers\LiveJasmin\LiveJasminAdapter(new LiveCamForge\Core\Config([
    'livejasmin' => ['categories' => ['girl', 'boy', 'trans', 'couple']],
]));
smoke_assert($liveJasminCategories->invoke($legacyLiveJasmin, ['f', 'm', 't', 'c']) === ['girl', 'gay', 'transgender', 'couple']);
smoke_assert($liveJasminCategories->invoke($liveJasmin, ['t']) === ['transgender']);
smoke_assert($liveJasminCategories->invoke($liveJasmin, ['c']) === ['lesbian', 'couple']);
smoke_assert($liveJasmin->capabilities()->enabled() === ['embed', 'room_status', 'age', 'tags', 'media_proxy', 'affiliate_links', 'geo_restrictions', 'postback_tracking']);
smoke_assert($liveJasmin->isRoomUrlAllowed('https://ctwmsg.com/?performerName=EvangelineVoss') === true);
smoke_assert($liveJasmin->isRoomUrlAllowed('https://example.com/?performerName=EvangelineVoss') === false);
smoke_assert($liveJasmin->isMediaUrlAllowed('https://galleryn2.vcmdiawe.com/example.jpg') === true);
smoke_assert($liveJasmin->isMediaUrlAllowed('https://example.com/example.jpg') === false);
$liveJasminPlayer = $liveJasmin->player(['username' => 'EvangelineVoss', 'gender' => 'f']);
smoke_assert($liveJasminPlayer?->mode === LiveCamForge\Providers\ProviderPlayer::MODE_SCRIPT);
smoke_assert($liveJasminPlayer?->sandboxWrapper === true);
smoke_assert(str_contains($liveJasminPlayer?->url ?? '', 'forcedPerformers%5B0%5D=EvangelineVoss'));
smoke_assert(str_starts_with($liveJasminPlayer?->url ?? '', 'https://edwmcr.com/embed/lf?'));
smoke_assert(str_contains($liveJasminPlayer?->url ?? '', 'pstool=202_1'));
smoke_assert(str_contains($liveJasminPlayer?->url ?? '', 'vp%5BshowChat%5D='));
smoke_assert(!str_contains($liveJasminPlayer?->url ?? '', 'vp%5BshowChat%5D=true'));
smoke_assert($liveJasmin->resolvePlayer($liveJasminPlayer) === $liveJasminPlayer);
$liveJasminFull = new LiveCamForge\Providers\LiveJasmin\LiveJasminAdapter(new LiveCamForge\Core\Config([
    'livejasmin' => [
        'ps_id' => 'affiliate_test',
        'access_key' => '1234567890abcdef1234567890abcdef',
        'player_mode' => 'full_embed',
        'widget_endpoint' => 'https://edwmcr.com/embed/lfcht',
        'widget_tool' => '320_1',
    ],
]));
$liveJasminFullPlayer = $liveJasminFull->player(['username' => 'EvangelineVoss', 'gender' => 'f']);
smoke_assert(str_starts_with($liveJasminFullPlayer?->url ?? '', 'https://edwmcr.com/embed/lfcht?'));
smoke_assert(str_contains($liveJasminFullPlayer?->url ?? '', 'vp%5BshowChat%5D=true'));
$trackedLiveJasmin = new LiveCamForge\Providers\LiveJasmin\LiveJasminAdapter(new LiveCamForge\Core\Config([
    'livejasmin' => [
        'ps_id' => 'affiliate_test',
        'access_key' => '1234567890abcdef1234567890abcdef',
        'widget_endpoint' => 'https://edwmcr.com/embed/lfcht',
        'postback' => ['enabled' => true],
    ],
]));
$trackedLiveJasminRoom = $trackedLiveJasmin->trackedRoomUrl(
    'https://ctwmsg.com/?performerName=EvangelineVoss',
    'ce_1234567890abcdef',
    'livecamforge'
);
smoke_assert(str_contains($trackedLiveJasminRoom, 'subAffId=ce_1234567890abcdef'));
$trackedLiveJasminPlayer = $trackedLiveJasmin->player(
    ['username' => 'EvangelineVoss', 'gender' => 'f'],
    ['sub_aff_id' => 'ce_abcdef1234567890']
);
smoke_assert(str_contains($trackedLiveJasminPlayer?->url ?? '', 'subAffId=ce_abcdef1234567890'));
smoke_assert(LiveCamForge\Postbacks\LiveJasminPostbackHandler::inferEventType('', 4.2, 21.0, true, false) === 'first_bill');
smoke_assert(LiveCamForge\Postbacks\LiveJasminPostbackHandler::inferEventType('', 4.2, 21.0, false, true) === 'rebill');
smoke_assert(LiveCamForge\Postbacks\LiveJasminPostbackHandler::inferEventType('', -4.2, -21.0, false, false) === 'chargeback');
smoke_assert(LiveCamForge\Postbacks\LiveJasminPostbackHandler::inferEventType('refund', 0, 0, false, false) === 'refund');
$normalizeLiveJasminStatus = new ReflectionMethod($liveJasmin, 'normalizeRoomStatus');
smoke_assert($normalizeLiveJasminStatus->invoke($liveJasmin, 'free_chat', []) === 'public');
smoke_assert($normalizeLiveJasminStatus->invoke($liveJasmin, 'private_chat', []) === 'private');
smoke_assert($normalizeLiveJasminStatus->invoke($liveJasmin, 'offline', []) === 'away');
$normalizeLiveJasminGender = new ReflectionMethod($liveJasmin, 'normalizeGender');
smoke_assert($normalizeLiveJasminGender->invoke($liveJasmin, 'gay', []) === 'm');
smoke_assert($normalizeLiveJasminGender->invoke($liveJasmin, 'transgender', []) === 't');
smoke_assert($normalizeLiveJasminGender->invoke($liveJasmin, 'lesbian', []) === 'f');
smoke_assert($normalizeLiveJasminGender->invoke($liveJasmin, 'couple', []) === 'c');
$normalizeLiveJasmin = new ReflectionMethod($liveJasmin, 'normalize');
$normalizedLiveJasmin = $normalizeLiveJasmin->invoke($liveJasmin, [
    'uniqueModelId' => 'model-123',
    'performerId' => 'EvangelineVoss',
    'displayName' => 'Evangeline Voss',
    'status' => 'free_chat',
    'category' => 'girl',
    'ethnicity' => 'latin',
    'details' => [
        'appearances' => ['long nails'],
        'willingnesses' => ['anal sex'],
        'languages' => ['english'],
    ],
    'persons' => [[
        'sex' => 'female',
        'age' => '29',
        'countryCode' => 'RO',
        'body' => ['build' => 'athletic', 'hairColor' => 'blonde'],
    ]],
    'profilePictureUrl' => [
        'size896x504' => 'https://galleryn2.vcmdiawe.com/example.jpg',
    ],
    'chatRoomUrl' => 'https://ctwmsg.com/?performerName=EvangelineVoss',
    'isNewbie' => 1,
    'bannedCountries' => ['UK', 'US:NY', 'US:NY'],
], 'girl', 0.75);
smoke_assert($normalizedLiveJasmin instanceof LiveCamForge\Models\Performer);
smoke_assert($normalizedLiveJasmin->providerId === 'model-123');
smoke_assert($normalizedLiveJasmin->gender === 'f');
smoke_assert($normalizedLiveJasmin->age === 29);
smoke_assert($normalizedLiveJasmin->countryCode === 'RO');
smoke_assert($normalizedLiveJasmin->roomStatus === 'public');
smoke_assert($normalizedLiveJasmin->providerNew === true);
smoke_assert($normalizedLiveJasmin->geoBlocks === ['GB', 'US:NY']);
smoke_assert($normalizedLiveJasmin->viewers === null);
smoke_assert($normalizedLiveJasmin->popularityScore === 0.75);
smoke_assert(in_array('long-nails', $normalizedLiveJasmin->tags, true));
smoke_assert(in_array('anal-sex', $normalizedLiveJasmin->tags, true));


smoke_assert(LiveCamForge\Providers\CrakRevenue\CrakRevenueAdapter::providerForOfferId(6224) === 'crakrevenue_streamate');
smoke_assert(LiveCamForge\Providers\CrakRevenue\CrakRevenueAdapter::providerForOfferId(4487) === 'crakrevenue_awempire');
smoke_assert(LiveCamForge\Providers\CrakRevenue\CrakRevenueAdapter::goalName('crakrevenue_stripchat', 33281) === 'chargeback');
smoke_assert(LiveCamForge\Providers\CrakRevenue\CrakRevenueAdapter::goalName('crakrevenue_awempire', 0) === 'click');
$trackedCrak = new LiveCamForge\Providers\CrakRevenue\CrakRevenueAdapter(new LiveCamForge\Core\Config([
    'crakrevenue' => ['postback' => ['enabled' => true]],
]), 'crakrevenue_chaturbate');
$trackedCrakRoom = $trackedCrak->trackedRoomUrl(
    'https://t.frtayb.com/999999/3688/0?aff_sub5=STATIC_TEST',
    'lcf_1234567890abcdef',
    'livecamforge'
);
smoke_assert(str_contains($trackedCrakRoom, 'aff_sub=lcf_1234567890abcdef'));
smoke_assert(str_contains($trackedCrakRoom, 'aff_sub5=STATIC_TEST'));
smoke_assert(is_file($root . '/postback.php'));
smoke_assert(is_file($root . '/database/migrations/009_add_conversion_tracking.sql'));
smoke_assert(is_file($root . '/database/migrations/010_extend_multiprovider_conversion_tracking.sql'));
smoke_assert(is_file($root . '/database/migrations/011_add_traffic_source.sql'));
smoke_assert(is_file($root . '/database/migrations/012_add_retention_index.sql'));
smoke_assert(is_file($root . '/database/migrations/013_create_traffic_landings.sql'));
smoke_assert(is_file($root . '/database/migrations/014_add_provider_new_flag.sql'));
smoke_assert(str_contains((string) file_get_contents($root . '/database/migrations/014_add_provider_new_flag.sql'), 'provider_is_new'));
smoke_assert(is_file($root . '/database/migrations/016_add_dashboard_indexes.sql'));
smoke_assert(str_contains((string) file_get_contents($root . '/database/migrations/016_add_dashboard_indexes.sql'), 'idx_online_provider_gender'));
smoke_assert(method_exists(LiveCamForge\Repositories\PerformerRepository::class, 'countOnlineByProviders'));
smoke_assert(method_exists(LiveCamForge\Repositories\SyncRunRepository::class, 'latestSuccessfulByProviders'));
smoke_assert(method_exists(LiveCamForge\Repositories\PerformerRepository::class, 'countOnlineForFilterSets'));
smoke_assert(is_file($root . '/database/migrations/017_add_catalog_count_index.sql'));
smoke_assert(str_contains((string) file_get_contents($root . '/database/migrations/017_add_catalog_count_index.sql'), 'idx_catalog_online_gender_provider'));
smoke_assert(is_file($root . '/database/migrations/018_add_performer_country.sql'));
smoke_assert(str_contains((string) file_get_contents($root . '/database/migrations/018_add_performer_country.sql'), 'country_code'));
smoke_assert(is_file($root . '/database/migrations/019_separate_viewers_popularity.sql'));
smoke_assert(str_contains((string) file_get_contents($root . '/database/migrations/019_separate_viewers_popularity.sql'), 'popularity_score'));
smoke_assert(is_file($root . '/database/migrations/020_add_indexed_catalog_sort.sql'));
smoke_assert(str_contains((string) file_get_contents($root . '/database/migrations/020_add_indexed_catalog_sort.sql'), 'idx_online_watch_sort'));
smoke_assert(is_file($root . '/database/migrations/021_optimize_cold_and_deep_catalog.sql'));
$deepCatalogMigration = (string) file_get_contents($root . '/database/migrations/021_optimize_cold_and_deep_catalog.sql');
smoke_assert(str_contains($deepCatalogMigration, 'has_geo_blocks'));
smoke_assert(str_contains($deepCatalogMigration, 'idx_online_geo_watch_sort'));
smoke_assert(str_contains($deepCatalogMigration, 'idx_online_geo_catalog'));
smoke_assert($italian->get('filters.sort.provider_popular') === 'Popolari sui provider');
$performerRepositorySource = (string) file_get_contents($root . '/app/Repositories/PerformerRepository.php');
smoke_assert(!str_contains($performerRepositorySource, '\'tags_json\' => "IFNULL(tags_json, $null)"'));
smoke_assert(str_contains($performerRepositorySource, '$data[\'tags_json\'] = json_encode($performer->tags, JSON_UNESCAPED_SLASHES);'));
smoke_assert(!str_contains($performerRepositorySource, '(viewers IS NULL) ASC, viewers DESC'));
smoke_assert(str_contains($performerRepositorySource, 'popularity_score DESC'));
smoke_assert(str_contains($performerRepositorySource, 'FORCE INDEX (idx_online_watch_sort)'));
smoke_assert(str_contains($performerRepositorySource, 'FORCE INDEX (idx_online_geo_watch_sort)'));
smoke_assert(str_contains($performerRepositorySource, 'watch_sort_score DESC, id DESC'));
smoke_assert(str_contains($performerRepositorySource, "SELECT id FROM performers"));
smoke_assert(str_contains($performerRepositorySource, "return 'AND has_geo_blocks = 0 '"));
smoke_assert(str_contains($performerRepositorySource, "\$data['has_geo_blocks']"));
smoke_assert(method_exists(LiveCamForge\Repositories\PerformerRepository::class, 'availableCountries'));
smoke_assert(is_file($root . '/app/Core/CountryNames.php'));
smoke_assert(is_file($root . '/tests/country-feed-diagnostic.php'));
smoke_assert(str_contains((string) file_get_contents($root . '/tests/country-feed-diagnostic.php'), 'No credentials'));
smoke_assert(is_file($root . '/app/Services/CatalogCountCache.php'));
smoke_assert(is_file($root . '/app/Core/PerformanceProfiler.php'));
smoke_assert(str_contains((string) file_get_contents($root . '/public/index.php'), 'X-LiveCamForge-Performance'));
smoke_assert(str_contains((string) file_get_contents($root . '/app/Repositories/PerformerRepository.php'), "PerformanceProfiler::start('catalog.count_query')"));
smoke_assert(str_contains((string) file_get_contents($root . '/app/Repositories/PerformerRepository.php'), 'provider_is_new IS NULL'));
$performerCardSource = (string) file_get_contents($root . '/templates/partials/performer-card.php');
smoke_assert(str_contains($performerCardSource, "(int) (\$performer['provider_is_new'] ?? 0) === 1"));
smoke_assert(str_contains($performerCardSource, 'class="new-badge"'));
smoke_assert(str_contains((string) file_get_contents($root . '/public/assets/app.css'), '.new-badge'));
smoke_assert($english->get('performer.new_badge') === 'NEW');
smoke_assert($italian->get('performer.new_label') === 'Nuova secondo il provider');
$homeTemplateSource = (string) file_get_contents($root . '/templates/home.php');
$modelTemplateSource = (string) file_get_contents($root . '/templates/model.php');
smoke_assert(!str_contains($homeTemplateSource, "translator->get('common.provider')"));
smoke_assert(str_contains($modelTemplateSource, '$showProviderIdentity'));
smoke_assert(str_contains($modelTemplateSource, "catalog['show_provider_filter']"));
smoke_assert(str_contains($modelTemplateSource, "catalog['show_provider_badges']"));
smoke_assert(str_contains($modelTemplateSource, "model.external_note_generic"));
smoke_assert(str_contains($modelTemplateSource, "model.meta_description_generic"));
smoke_assert(str_contains($modelTemplateSource, '$publicProviderName'));
smoke_assert(!str_contains($modelTemplateSource, '$provider->displayName()'));
smoke_assert(str_contains((string) file_get_contents($root . '/templates/recruitment.php'), 'publicDisplayName'));
smoke_assert(str_contains((string) file_get_contents($root . '/templates/admin-landings.php'), '$availableProviderPublicLabels'));
smoke_assert($english->get('model.external_note_generic') === 'The room opens in a new tab.');
smoke_assert($italian->get('model.meta_description_generic', ['name' => 'Aurora']) === 'Scopri Aurora, attualmente live in cam.');
smoke_assert(is_file($root . '/templates/sitemap.php'));
smoke_assert(is_file($root . '/templates/recruitment.php'));
smoke_assert(!str_contains((string) file_get_contents($root . '/templates/model.php'), 'class="model-status'));
smoke_assert(is_file($root . '/app/Core/ProviderPolicy.php'));
smoke_assert(is_file($root . '/app/Services/CrakRevenueAuthorization.php'));
smoke_assert(class_exists(LiveCamForge\Services\CrakRevenueAuthorization::class));
smoke_assert(method_exists(LiveCamForge\Providers\CrakRevenue\CrakRevenueClient::class, 'testBrandsDetailed'));
smoke_assert(is_file($root . '/app/Core/SafeMarkdown.php'));
smoke_assert(is_file($root . '/app/Repositories/TrafficLandingRepository.php'));
smoke_assert(is_file($root . '/templates/admin-landings.php'));
foreach ([
    'README.md',
    'CHANGELOG.md',
    'CONTRIBUTING.md',
    'docs/README.md',
    'docs/GETTING_STARTED.md',
    'docs/INSTALLATION.md',
    'docs/ADMIN_GUIDE.md',
    'docs/CONFIGURATION.md',
    'docs/providers/README.md',
    'docs/CRON_AND_SYNC.md',
    'docs/CONVERSION_TRACKING.md',
    'docs/PERFORMANCE.md',
    'docs/DEPLOYMENT.md',
    'docs/SECURITY.md',
    'docs/TROUBLESHOOTING.md',
    'docs/UPGRADING.md',
    'docs/DEVELOPMENT.md',
    'docs/PROVIDER_DEVELOPMENT.md',
    'docs/TRANSLATIONS.md',
    'docs/DOCUMENTATION_GUIDE.md',
    'docs/UPGRADE_1.0.0.md',
    'docs/UPGRADE_1.0.1.md',
] as $documentationFile) {
    smoke_assert(is_file($root . '/' . $documentationFile));
}
smoke_assert(str_contains((string) file_get_contents($root . '/docs/README.md'), 'English only'));
$installationDocs = (string) file_get_contents($root . '/docs/INSTALLATION.md');
$syncDocs = (string) file_get_contents($root . '/docs/CRON_AND_SYNC.md');
$deploymentDocs = (string) file_get_contents($root . '/docs/DEPLOYMENT.md');
$conversionDocs = (string) file_get_contents($root . '/docs/CONVERSION_TRACKING.md');
smoke_assert(str_contains($installationDocs, 'Admin → Operations'));
smoke_assert(str_contains($installationDocs, 'CLI access is optional'));
smoke_assert(str_contains($syncDocs, 'Interactive shell/SSH access is **not required**'));
smoke_assert(str_contains($syncDocs, 'Hosting control-panel scheduler/cron'));
smoke_assert(str_contains($syncDocs, 'every 10 minutes'));
smoke_assert(str_contains($syncDocs, 'around **8 minutes**'));
smoke_assert(str_contains($syncDocs, 'at least **2× the typical full-sync duration**'));
smoke_assert(!str_contains($syncDocs, 'CLI is the production path'));
smoke_assert(str_contains($deploymentDocs, 'Interactive shell/SSH access is not required'));
smoke_assert(str_contains($conversionDocs, 'Conversion tracking inside LiveCamForge is **optional**'));
smoke_assert(!str_contains($conversionDocs, 'will be expanded during 0.26.x'));
smoke_assert(!is_dir($root . '/docs/it'));
smoke_assert(!is_file($root . '/docs/USER_GUIDE.md'));
smoke_assert(!is_file($root . '/docs/DEVELOPER_GUIDE.md'));
$landingRepositorySource = (string) file_get_contents($root . '/app/Repositories/TrafficLandingRepository.php');
$landingAdminSource = (string) file_get_contents($root . '/templates/admin-landings.php');
smoke_assert(!str_contains($landingRepositorySource, 'private const LOCALES'));
smoke_assert(str_contains($landingAdminSource, 'foreach ($landingLanguages as $locale => $language)'));
smoke_assert(!str_contains($landingAdminSource, "['en' => 'English', 'it' => 'Italiano']"));
smoke_assert(str_contains((string) file_get_contents($root . '/templates/model.php'), '$performerPolicy->indexPerformerPages'));
smoke_assert(str_contains((string) file_get_contents($root . '/app/Services/SyncPerformers.php'), 'deleteStale'));
smoke_assert(str_contains((string) file_get_contents($root . '/app/Services/SyncPerformers.php'), 'PerformerTypes::accepts'));
smoke_assert(str_contains((string) file_get_contents($root . '/app/Repositories/PerformerRepository.php'), 'genderScopeSql'));
$catalogSourcesAdminSource = (string) file_get_contents($root . '/templates/admin-catalog-sources.php');
smoke_assert(str_contains($catalogSourcesAdminSource, 'enabled_providers[]'));
smoke_assert(str_contains($catalogSourcesAdminSource, 'catalog_performer_types[]'));
smoke_assert(!str_contains((string) file_get_contents($root . '/templates/admin-configuration.php'), 'enabled_providers[]'));
smoke_assert(!str_contains((string) file_get_contents($root . '/templates/admin-configuration.php'), 'catalog_performer_types[]'));
smoke_assert(str_contains((string) file_get_contents($root . '/templates/home.php'), '$showGenderFilter'));
smoke_assert(str_contains((string) file_get_contents($root . '/templates/home.php'), '$showCountryFilter'));
smoke_assert(str_contains($landingAdminSource, 'filter_country'));
smoke_assert($english->get('filters.country') === 'Country');
smoke_assert($italian->get('filters.all_countries') === 'Tutte le nazioni');
smoke_assert(str_contains((string) file_get_contents($root . '/public/index.php'), 'CatalogReturn::url'));
smoke_assert(str_contains((string) file_get_contents($root . '/app/Providers/Chaturbate/ChaturbateAdapter.php'), 'isApiEndpointAllowed'));
smoke_assert(str_contains((string) file_get_contents($root . '/app/Providers/LiveJasmin/LiveJasminAdapter.php'), 'isFeedEndpointAllowed'));
smoke_assert(str_contains((string) file_get_contents($root . '/app/Providers/BongaCams/BongaCamsAdapter.php'), 'isApiEndpointAllowed'));
smoke_assert(str_contains((string) file_get_contents($root . '/app/Providers/Cam4/Cam4Adapter.php'), 'api.cam4pays.com'));
smoke_assert(str_contains((string) file_get_contents($root . '/app/Services/Cam4ConversionSync.php'), 'isTuneEndpointAllowed'));
smoke_assert(str_contains((string) file_get_contents($root . '/app/Services/MediaProxy.php'), 'isSafeRemoteUrl'));
smoke_assert(str_contains((string) file_get_contents($root . '/app/Core/Logger.php'), '[redacted]'));
smoke_assert(str_contains((string) file_get_contents($root . '/.htaccess'), 'Options -Indexes'));
smoke_assert(is_file($root . '/docs/NGINX_SECURITY_EXAMPLE.md'));

$performerRepositorySource = (string) file_get_contents($root . '/app/Repositories/PerformerRepository.php');
smoke_assert(!str_contains($performerRepositorySource, '\'tags_json\' => "IFNULL(tags_json, $null)"'));
smoke_assert(str_contains($performerRepositorySource, '$data[\'tags_json\'] = json_encode($performer->tags, JSON_UNESCAPED_SLASHES);'));
smoke_assert(is_file($root . '/database/migrations/022_add_performer_tag_index.sql'));

// 0.27.15 regression: recruitment CTA eligibility is provider-specific and must also work from admin preview before publication.
$recruitmentGoSource = file_get_contents(__DIR__ . '/../recruitment-go.php');
smoke_assert(is_string($recruitmentGoSource));
smoke_assert(str_contains($recruitmentGoSource, '!($entry[\'enabled\'] ?? false)'));
smoke_assert(!str_contains($recruitmentGoSource, '!($recruitment[\'enabled\'] ?? false)'));
smoke_assert(str_contains($recruitmentGoSource, "header('Location: ' . \$destination, true, 302)"));

// 0.99.0 RC3 regression: deployment Base URL is editable again and safely file-owned.
$adminConfigurationSource = (string) file_get_contents($root . '/templates/admin-configuration.php');
$localConfigManagerSource = (string) file_get_contents($root . '/app/Core/LocalConfigManager.php');
smoke_assert(str_contains($adminConfigurationSource, 'name="seo_base_url"'));
smoke_assert(str_contains($localConfigManagerSource, "array_key_exists('seo_base_url', \$input)"));
smoke_assert(str_contains($localConfigManagerSource, "\$config['seo']['base_url'] = \$baseUrl"));

// 0.99.0 RC3 regression: SEO landing pagination preserves visitor query filters.
$publicIndexSource = (string) file_get_contents($root . '/public/index.php');
smoke_assert(str_contains($publicIndexSource, 'parse_str(CatalogReturn::query($_GET), $query)'));
smoke_assert(str_contains($publicIndexSource, "unset(\$query['page'], \$query['tag_cursor'], \$query['tag_dir'])"));

// 0.99.0 RC3 deployment UX: shared-hosting defaults and cron acknowledgement.
$installerSourceRc3 = (string) file_get_contents($root . '/install/index.php');
$adminSourceRc3 = (string) file_get_contents($root . '/admin/index.php');
$adminTemplateRc3 = (string) file_get_contents($root . '/templates/admin.php');
smoke_assert(str_contains($installerSourceRc3, "\$_POST['host'] ?? 'localhost'"));
smoke_assert(str_contains($adminSourceRc3, "deployment.cron_confirmed_at"));
smoke_assert(str_contains($adminTemplateRc3, '/home/account/public_html/livecamforge/bin/sync.php'));
smoke_assert(str_contains($adminTemplateRc3, '/home/account/public_html/livecamforge/bin/sync-conversions.php cam4'));


// RC3 hardening regression: Admin sessions are isolated per physical installation path.
$adminIndexSource = (string) file_get_contents($root . '/admin/index.php');
smoke_assert(str_contains($adminIndexSource, "\$adminScriptName = str_replace"));
smoke_assert(str_contains($adminIndexSource, "\$adminCookiePath = \$adminBasePath === '' || \$adminBasePath === '.' ? '/' : \$adminBasePath . '/';"));
smoke_assert(str_contains($adminIndexSource, "\$adminSessionName .= '_' . substr(hash('sha256', \$adminCookiePath), 0, 12);"));
smoke_assert(str_contains($adminIndexSource, "'path' => \$adminCookiePath"));

$deriveAdminSessionScope = static function (string $scriptName, string $configuredName = 'livecamforge_admin'): array {
    $scriptName = str_replace('\\', '/', $scriptName);
    $adminDirectory = rtrim(str_replace('\\', '/', dirname($scriptName)), '/');
    $adminBasePath = rtrim(str_replace('\\', '/', dirname($adminDirectory)), '/');
    $cookiePath = $adminBasePath === '' || $adminBasePath === '.' ? '/' : $adminBasePath . '/';
    $sessionName = $configuredName;
    if ($cookiePath !== '/') {
        $sessionName .= '_' . substr(hash('sha256', $cookiePath), 0, 12);
    }

    return [$cookiePath, $sessionName];
};

[$rootCookiePath, $rootSessionName] = $deriveAdminSessionScope('/admin/index.php');
smoke_assert($rootCookiePath === '/');
smoke_assert($rootSessionName === 'livecamforge_admin');

[$testCookiePath, $testSessionName] = $deriveAdminSessionScope('/test/admin/index.php');
smoke_assert($testCookiePath === '/test/');
smoke_assert($testSessionName !== 'livecamforge_admin');
smoke_assert(str_starts_with($testSessionName, 'livecamforge_admin_'));


// 1.0.1 Demo mode regressions.
smoke_assert(\LiveCamForge\Core\DemoMode::providerNames() === ['demo_alpha', 'demo_beta']);
smoke_assert(in_array('demo_alpha', \LiveCamForge\Providers\ProviderFactory::availableNames(), true));
smoke_assert(in_array('demo_beta', \LiveCamForge\Providers\ProviderFactory::availableNames(), true));
$demoAlphaFixture = json_decode((string) file_get_contents($root . '/database/demo-alpha-performers.json'), true, 512, JSON_THROW_ON_ERROR);
$demoBetaFixture = json_decode((string) file_get_contents($root . '/database/demo-beta-performers.json'), true, 512, JSON_THROW_ON_ERROR);
smoke_assert(count($demoAlphaFixture) === 40);
smoke_assert(count($demoBetaFixture) === 40);
smoke_assert(is_file($root . '/public/assets/demo/demo_alpha/01.svg'));
smoke_assert(is_file($root . '/public/assets/demo/demo_beta/40.svg'));
$demoAlphaProvider = \LiveCamForge\Providers\ProviderFactory::make('demo_alpha', $config, $root);
smoke_assert($demoAlphaProvider->name() === 'demo_alpha');
smoke_assert($demoAlphaProvider->displayName() === 'Demo Alpha');
smoke_assert(count($demoAlphaProvider->fetch()) === 40);
smoke_assert(str_contains((string) file_get_contents($root . '/public/index.php'), "Disallow: /"));
smoke_assert(str_contains((string) file_get_contents($root . '/admin/index.php'), 'DemoMode::blockedAdminActions()'));


// 1.0.1 Demo installer UX: public Demo mode owns provider selection.
$installer101 = (string) file_get_contents($root . '/install/index.php');
smoke_assert(str_contains($installer101, 'data-demo-mode-choice'));
smoke_assert(str_contains($installer101, 'data-provider-fieldset'));
smoke_assert(str_contains($installer101, 'choice.checked = false;'));
smoke_assert(str_contains($installer101, 'choice.disabled = demoMode;'));
smoke_assert(str_contains($installer101, "demoModeChoice?.addEventListener('change', refreshProviderConfigs)"));
smoke_assert(str_contains($installer101, 'installer.demo_mode_providers_hint'));


// 1.0.1 Demo catalog configuration: local demo providers require no credentials.
$operationalSettingsSource = (string) file_get_contents($root . '/app/Core/OperationalSettings.php');
smoke_assert(str_contains($operationalSettingsSource, "'demo', 'demo_alpha', 'demo_beta' => true"));
$adminProviderTemplate101 = (string) file_get_contents($root . '/templates/admin-provider-configuration.php');
smoke_assert(str_contains($adminProviderTemplate101, 'Demo Alpha'));
smoke_assert(str_contains($adminProviderTemplate101, 'Demo Beta'));
smoke_assert(str_contains($adminProviderTemplate101, 'admin.demo.provider_local_hint'));


// 1.0.1 Public Demo recruitment policy.
smoke_assert(\LiveCamForge\Core\DemoMode::modelRecruitmentUrl() === 'https://livecamforge.com/become-a-model/');
smoke_assert(\LiveCamForge\Core\DemoMode::webmasterRecruitmentUrl() === 'https://livecamforge.com/for-webmasters/');
smoke_assert(!in_array('save_recruitment', \LiveCamForge\Core\DemoMode::blockedAdminActions(), true));
smoke_assert(!in_array('save_webmaster_recruitment', \LiveCamForge\Core\DemoMode::blockedAdminActions(), true));
$adminDemo101 = (string) file_get_contents($root . '/admin/index.php');
smoke_assert(str_contains($adminDemo101, "\$name !== 'demo'"));
smoke_assert(str_contains($adminDemo101, 'DemoMode::modelRecruitmentUrl()'));
smoke_assert(str_contains($adminDemo101, 'DemoMode::webmasterRecruitmentUrl()'));
$catalogDemo101 = (string) file_get_contents($root . '/templates/admin-catalog-sources.php');
smoke_assert(str_contains($catalogDemo101, 'demoCatalogProvider'));


// 1.0.1 Public Demo catalog source lock.
$catalogSourcesDemo101 = (string) file_get_contents($root . '/templates/admin-catalog-sources.php');
smoke_assert(str_contains($catalogSourcesDemo101, "<?= \$demoMode ? 'disabled' : '' ?>"));
$adminDemoCatalog101 = (string) file_get_contents($root . '/admin/index.php');
smoke_assert(str_contains($adminDemoCatalog101, 'unexpectedDemoSources'));
smoke_assert(str_contains($adminDemoCatalog101, 'admin.demo.catalog_sources_locked'));


// 1.0.1 Public Demo documentation.
$publicDemoDoc101 = (string) file_get_contents($root . '/docs/PUBLIC_DEMO.md');
smoke_assert(str_contains($publicDemoDoc101, 'A Public Demo installation is not an upgrade path to production.'));
smoke_assert(str_contains($publicDemoDoc101, 'Demo Alpha'));
smoke_assert(str_contains($publicDemoDoc101, 'Demo Beta'));
smoke_assert(str_contains($publicDemoDoc101, 'https://livecamforge.com/become-a-model/'));
smoke_assert(str_contains($publicDemoDoc101, 'https://livecamforge.com/for-webmasters/'));
smoke_assert(str_contains($publicDemoDoc101, 'Do not convert the existing Public Demo installation into the live site.'));


// 0.27.16 regression: discovery and opportunity navigation are separate and wrap responsively.
$homeTemplate02716 = file_get_contents($root . '/templates/home.php');
$homeTemplate02716 .= file_get_contents($root . '/templates/partials/opportunities-nav.php');
$trafficCss02716 = file_get_contents($root . '/public/assets/traffic.css');
smoke_assert(str_contains($homeTemplate02716, 'traffic-nav-discovery'));
smoke_assert(str_contains($homeTemplate02716, 'traffic-special-nav'));
smoke_assert(str_contains($homeTemplate02716, "traffic.opportunities"));
smoke_assert(str_contains($trafficCss02716, 'flex-wrap:wrap'));
smoke_assert(str_contains($trafficCss02716, '.traffic-special-nav'));


// 0.99.0 RC2 hardening regressions.
$adminSourceRc2 = (string) file_get_contents($root . '/admin/index.php');
$securityHeadersRc2 = (string) file_get_contents($root . '/app/Core/SecurityHeaders.php');
$adminTemplateRc2 = (string) file_get_contents($root . '/templates/admin.php');
smoke_assert(str_contains($adminSourceRc2, "session.use_strict_mode"));
smoke_assert(str_contains($adminSourceRc2, "session.use_only_cookies"));
smoke_assert(str_contains($adminSourceRc2, 'AdminPasswordPolicy::isWeak'));
smoke_assert(str_contains($adminTemplateRc2, 'minlength="12"'));
smoke_assert(LiveCamForge\Core\AdminPasswordPolicy::isWeak('password1234', 'admin', 'LiveCamForge'));
smoke_assert(LiveCamForge\Core\AdminPasswordPolicy::isWeak('123456789012', 'admin', 'LiveCamForge'));
smoke_assert(!LiveCamForge\Core\AdminPasswordPolicy::isWeak('correct horse battery staple', 'admin', 'LiveCamForge'));
smoke_assert(str_contains($securityHeadersRc2, "X-Frame-Options: SAMEORIGIN"));
smoke_assert(str_contains($securityHeadersRc2, "frame-ancestors 'self'"));
foreach ([
    'app/Providers/Stripchat/StripchatAdapter.php',
    'app/Providers/Chaturbate/ChaturbateAdapter.php',
    'app/Providers/LiveJasmin/LiveJasminAdapter.php',
    'app/Providers/Cam4/Cam4Adapter.php',
    'app/Providers/CrakRevenue/CrakRevenueClient.php',
    'app/Providers/BongaCams/BongaCamsAdapter.php',
    'app/Services/Cam4ConversionSync.php',
    'app/Services/MediaProxy.php',
    'config/app.php',
] as $userAgentSourceFile) {
    $userAgentSource = (string) file_get_contents($root . '/' . $userAgentSourceFile);
    smoke_assert(!str_contains($userAgentSource, 'LiveCamForge/0.25.0'));
    smoke_assert(!str_contains($userAgentSource, 'LiveCamForge/0.25.10'));
    smoke_assert(!str_contains($userAgentSource, 'LiveCamForge-MediaProxy/0.25.0'));
}

// 1.1.0-dev18: mobile navigation/filter port + Random admin cleanup.
$homeDev18 = (string) file_get_contents($root . '/templates/home.php');
smoke_assert(str_contains($homeDev18, 'traffic-nav-toggle'));
smoke_assert(str_contains($homeDev18, 'traffic-nav-links'));
smoke_assert(str_contains($homeDev18, 'filters-mobile-toggle'));
smoke_assert(str_contains($homeDev18, 'filters-collapsible'));
smoke_assert(str_contains($homeDev18, "traffic-nav.js"));
smoke_assert(str_contains($homeDev18, "catalog-filters.js"));
smoke_assert(is_file($root . '/public/assets/traffic-nav.js'));
smoke_assert(is_file($root . '/public/assets/catalog-filters.js'));
smoke_assert(str_contains((string) file_get_contents($root . '/public/assets/traffic.css'), '.traffic-nav-toggle'));
smoke_assert(str_contains((string) file_get_contents($root . '/public/assets/catalog-filters.css'), '.filters-mobile-toggle'));
smoke_assert($english->get('traffic.menu') === 'Menu');
smoke_assert($english->get('filters.mobile_toggle') === 'Filters');
smoke_assert($italian->get('filters.mobile_toggle') === 'Filtri');
$appearanceDev18 = (string) file_get_contents($root . '/app/Core/AppearanceSettings.php');
$adminTemplateDev18 = (string) file_get_contents($root . '/templates/admin.php');
smoke_assert(!str_contains($appearanceDev18, 'random_catalog_cta_title'));
smoke_assert(!str_contains($appearanceDev18, 'random_catalog_cta_text'));
smoke_assert(!str_contains($adminTemplateDev18, 'random_catalog_cta_title'));
smoke_assert(!str_contains($adminTemplateDev18, 'random_catalog_cta_text'));
smoke_assert(str_contains($adminTemplateDev18, 'random_catalog_cta_button'));


// 1.1.0-dev19: keep special recruitment landings navigable from Random experiences.
$randomDev19 = (string) file_get_contents($root . '/templates/random.php');
$randomDev19 .= (string) file_get_contents($root . '/templates/partials/opportunities-nav.php');
smoke_assert(str_contains($randomDev19, "siteUrl->path('become-a-model/')"));
smoke_assert(str_contains($randomDev19, "translator->get('recruitment.nav')"));
smoke_assert(str_contains($randomDev19, "siteUrl->path('for-webmasters/')"));
smoke_assert(str_contains($randomDev19, "translator->get('webmaster_recruitment.nav')"));
smoke_assert(str_contains($randomDev19, '$recruitmentEnabled'));
smoke_assert(str_contains($randomDev19, '$webmasterRecruitmentEnabled'));

// 1.1.0-dev21: keep a wider per-session Random history to reduce near-term repeats.
$randomIndexSource = file_get_contents(__DIR__ . '/../public/index.php');
smoke_assert(str_contains((string) $randomIndexSource, 'array_slice(array_values(array_unique($randomHistory)), -50)'), 'Random Cam recent-history window should retain 50 performer IDs.');

// RC4: Random uses the same responsive header as Catalog.
$randomCssDev20 = (string) file_get_contents($root . '/public/assets/random-cam.css');
$randomJsDev20 = (string) file_get_contents($root . '/public/assets/random-cam.js');
smoke_assert(str_contains($randomDev19, '/templates/partials/public-header.php'));
smoke_assert(str_contains((string) file_get_contents($root . '/templates/home.php'), '/templates/partials/public-header.php'));
smoke_assert(str_contains((string) file_get_contents($root . '/templates/niches.php'), '/templates/partials/public-header.php'));
smoke_assert(str_contains($randomCssDev20, '.random-niche-summary'));
smoke_assert(str_contains($randomJsDev20, 'niche: app.dataset.niche'));

fwrite(STDOUT, "Smoke test superato: core, mobile navigation, mobile filters, Random Cam, landing speciali e tracking verificati.\n");

// 1.1.0-RC2 Niches
smoke_assert(is_file($root . '/database/migrations/028_add_niches.sql'));
smoke_assert(is_file($root . '/app/Repositories/NicheRepository.php'));
smoke_assert(is_file($root . '/app/Services/NicheMembershipService.php'));
smoke_assert(is_file($root . '/templates/niches.php'));
smoke_assert(is_file($root . '/templates/admin-niches.php'));
smoke_assert(str_contains((string) file_get_contents($root . '/.htaccess'), '^niches/'));
smoke_assert(str_contains((string) file_get_contents($root . '/app/Repositories/PerformerRepository.php'), 'niche_performers np'));
smoke_assert(str_contains((string) file_get_contents($root . '/app/Services/SyncPerformers.php'), 'rebuildProviderFromPerformers'));
smoke_assert(str_contains((string) file_get_contents($root . '/public/index.php'), "route'] ?? '') === 'niches'"));
smoke_assert(str_contains((string) file_get_contents($root . '/templates/sitemap.php'), "niches/"));
smoke_assert($english->get('niches.nav') === 'Niches');
smoke_assert($italian->get('niches.nav') === 'Nicchie');
