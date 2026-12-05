<?php
$nicheLocale = $translator->locale();
$nicheFallbackLocale = (string) $config->get('fallback_locale', 'en');
$nicheTitle = static function (array $niche) use ($nicheLocale, $nicheFallbackLocale): string {
    $content = is_array($niche['content'] ?? null) ? $niche['content'] : [];
    $first = reset($content);
    $localized = $content[$nicheLocale] ?? $content[$nicheFallbackLocale] ?? $content['en'] ?? (is_array($first) ? $first : []);
    return trim((string) ($localized['title'] ?? '')) ?: ((string) ($niche['slug'] ?? '') ?: 'New niche');
};
?>
<section class="landing-manager-heading panel">
    <div>
        <p class="eyebrow"><?= e($translator->get('admin.niches.eyebrow')) ?></p>
        <h2><?= e($translator->get('admin.niches.title')) ?></h2>
        <p><?= e($translator->get('admin.niches.intro')) ?></p>
    </div>
    <a class="button" href="?section=niches&amp;edit=new"><?= e($translator->get('admin.niches.add')) ?></a>
</section>

<div class="landing-manager-layout">
    <section class="panel landing-list-panel">
        <h2><?= e($translator->get('admin.niches.configured')) ?></h2>
        <div class="landing-list">
            <?php foreach ($nicheRecords as $slug => $niche): ?>
                <article class="landing-list-item<?= $nicheEdit && $nicheEdit['slug'] === $slug ? ' selected' : '' ?>" data-edit-url="?section=niches&amp;edit=<?= e(rawurlencode($slug)) ?>">
                    <div>
                        <div class="landing-badges">
                            <span class="run-status <?= $niche['enabled'] ? 'success' : 'failed' ?>"><?= e($niche['enabled'] ? $translator->get('admin.niches.enabled') : $translator->get('admin.niches.disabled')) ?></span>
                            <?php if ($niche['index']): ?><span class="landing-type indexable"><?= e($translator->get('admin.niches.indexable')) ?></span><?php endif; ?>
                        </div>
                        <strong><?= e($nicheTitle($niche)) ?></strong>
                        <code>/niches/<?= e($slug) ?>/</code>
                        <small><?= e($translator->get('admin.niches.matches', ['count' => $nicheCounts[$slug] ?? 0])) ?></small>
                    </div>
                    <div class="landing-list-actions">
                        <?php if ($niche['enabled']): ?><a href="../niches/<?= e(rawurlencode($slug)) ?>/" target="_blank" rel="noopener"><?= e($translator->get('admin.niches.preview')) ?></a><?php endif; ?>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </section>

    <section class="panel landing-editor-panel">
        <?php if ($nicheEdit === null): ?>
            <h2><?= e($translator->get('admin.niches.select_title')) ?></h2>
            <p class="muted"><?= e($translator->get('admin.niches.select_intro')) ?></p>
        <?php else: ?>
            <?php
            $isNew = ($nicheEdit['slug'] ?? '') === '';
            $mappings = is_array($nicheEdit['mappings'] ?? null) ? $nicheEdit['mappings'] : [];
            $content = is_array($nicheEdit['content'] ?? null) ? $nicheEdit['content'] : [];
            ?>
            <form method="post" class="landing-editor-form">
                <input type="hidden" name="csrf_token" value="<?= e($csrfToken) ?>">
                <input type="hidden" name="action" value="save_niche">
                <input type="hidden" name="return_section" value="niches">
                <input type="hidden" name="original_slug" value="<?= e($nicheEdit['slug'] ?? '') ?>">

                <div class="landing-editor-title">
                    <div><p class="eyebrow"><?= e($translator->get('admin.niches.editor_eyebrow')) ?></p><h2><?= e($isNew ? $translator->get('admin.niches.create_title') : $nicheTitle($nicheEdit)) ?></h2></div>
                    <?php if (!$isNew && !empty($nicheEdit['enabled'])): ?><a href="../niches/<?= e(rawurlencode((string) $nicheEdit['slug'])) ?>/" target="_blank" rel="noopener"><?= e($translator->get('admin.niches.preview')) ?></a><?php endif; ?>
                </div>

                <fieldset>
                    <legend><?= e($translator->get('admin.niches.settings')) ?></legend>
                    <label><?= e($translator->get('admin.niches.slug')) ?><input name="slug" maxlength="61" pattern="[a-z0-9][a-z0-9-]{0,60}" value="<?= e($nicheEdit['slug'] ?? '') ?>" <?= $isNew ? '' : 'readonly' ?> required></label>
                    <div class="form-grid two-columns">
                        <label><?= e($translator->get('admin.niches.minimum_results')) ?><input type="number" min="0" max="500" name="minimum_results" value="<?= e((int) ($nicheEdit['minimum_results'] ?? 8)) ?>"></label>
                        <label><?= e($translator->get('admin.niches.sort_order')) ?><input type="number" min="0" max="999" name="sort_order" value="<?= e((int) ($nicheEdit['sort_order'] ?? 100)) ?>"></label>
                    </div>
                    <label class="checkbox-field"><input type="checkbox" name="enabled" value="1" <?= !empty($nicheEdit['enabled']) ? 'checked' : '' ?>> <span><?= e($translator->get('admin.niches.enable')) ?></span></label>
                    <label class="checkbox-field"><input type="checkbox" name="show_in_navigation" value="1" <?= !array_key_exists('show_in_navigation', $nicheEdit) || !empty($nicheEdit['show_in_navigation']) ? 'checked' : '' ?>> <span><?= e($translator->get('admin.niches.show_navigation')) ?></span></label>
                    <label class="checkbox-field"><input type="checkbox" name="indexable" value="1" <?= !empty($nicheEdit['index']) ? 'checked' : '' ?>> <span><?= e($translator->get('admin.niches.make_indexable')) ?></span></label>
                    <small><?= e($translator->get('admin.niches.index_hint')) ?></small>
                </fieldset>

                <fieldset>
                    <legend><?= e($translator->get('admin.niches.mapping_title')) ?></legend>
                    <p class="muted"><?= e($translator->get('admin.niches.mapping_intro')) ?></p>
                    <label><?= e($translator->get('admin.niches.generic_tags')) ?><textarea name="mapping_generic" rows="3" placeholder="feet, foot-fetish"><?= e(implode(', ', is_array($mappings['generic'] ?? null) ? $mappings['generic'] : [])) ?></textarea></label>
                    <?php foreach ($providerNames as $provider): ?>
                        <label><?= e($providerLabels[$provider] ?? ucfirst($provider)) ?><textarea name="mapping_<?= e($provider) ?>" rows="2" placeholder="provider-specific-tag"><?= e(implode(', ', is_array($mappings[$provider] ?? null) ? $mappings[$provider] : [])) ?></textarea></label>
                    <?php endforeach; ?>
                </fieldset>

                <fieldset>
                    <legend><?= e($translator->get('admin.niches.seo_content')) ?></legend>
                    <p class="muted"><?= e($translator->get('admin.niches.seo_hint')) ?></p>
                    <div class="localized-editor" data-localized-editor data-default-locale="<?= e($nicheLocale) ?>">
                        <div class="localized-language-tabs" role="tablist">
                            <?php foreach ($landingLanguages as $locale => $language): ?>
                                <button type="button" class="localized-language-tab<?= $locale === $nicheLocale ? ' active' : '' ?>" data-language-tab="<?= e($locale) ?>"><?= e($language['name'] ?? strtoupper((string) $locale)) ?></button>
                            <?php endforeach; ?>
                        </div>
                        <?php foreach ($landingLanguages as $locale => $language):
                            $v = is_array($content[$locale] ?? null) ? $content[$locale] : [];
                            $faq = is_array($v['faq'] ?? null) ? $v['faq'] : [];
                        ?>
                            <div class="localized-language-panel<?= $locale === $nicheLocale ? ' active' : '' ?>" data-language-panel="<?= e($locale) ?>">
                                <label><?= e($translator->get('admin.niches.seo_title')) ?><input name="title_<?= e($locale) ?>" maxlength="160" value="<?= e($v['title'] ?? '') ?>"></label>
                                <label><?= e($translator->get('admin.niches.heading')) ?><input name="heading_<?= e($locale) ?>" maxlength="180" value="<?= e($v['heading'] ?? '') ?>"></label>
                                <label><?= e($translator->get('admin.niches.eyebrow_field')) ?><input name="eyebrow_<?= e($locale) ?>" maxlength="100" value="<?= e($v['eyebrow'] ?? '') ?>"></label>
                                <label><?= e($translator->get('admin.niches.meta_description')) ?><textarea name="description_<?= e($locale) ?>" maxlength="320" rows="2"><?= e($v['description'] ?? '') ?></textarea></label>
                                <label><?= e($translator->get('admin.niches.introduction')) ?><textarea name="intro_<?= e($locale) ?>" maxlength="3000" rows="5"><?= e($v['intro'] ?? '') ?></textarea></label>
                                <label><?= e($translator->get('admin.niches.body')) ?><textarea name="body_<?= e($locale) ?>" maxlength="30000" rows="8"><?= e($v['body'] ?? '') ?></textarea><small><?= e($translator->get('admin.niches.markdown_hint')) ?></small></label>
                                <details class="faq-editor"><summary><?= e($translator->get('admin.niches.faq')) ?></summary>
                                    <?php for ($i=0;$i<5;$i++): $item=$faq[$i]??[]; ?>
                                        <div class="faq-editor-row">
                                            <label><?= e($translator->get('admin.niches.faq_question', ['number'=>$i+1])) ?><input name="faq_question_<?= e($locale) ?>[]" maxlength="300" value="<?= e($item['question'] ?? '') ?>"></label>
                                            <label><?= e($translator->get('admin.niches.faq_answer')) ?><textarea name="faq_answer_<?= e($locale) ?>[]" maxlength="2000" rows="2"><?= e($item['answer'] ?? '') ?></textarea></label>
                                        </div>
                                    <?php endfor; ?>
                                </details>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </fieldset>

                <button class="button" type="submit"><?= e($translator->get('admin.niches.save')) ?></button>
            </form>
            <?php if (!$isNew): ?>
                <form method="post" class="danger-zone" onsubmit="return confirm(<?= e(json_encode($translator->get('admin.niches.delete_confirm'))) ?>)">
                    <input type="hidden" name="csrf_token" value="<?= e($csrfToken) ?>">
                    <input type="hidden" name="action" value="delete_niche">
                    <input type="hidden" name="return_section" value="niches">
                    <input type="hidden" name="slug" value="<?= e($nicheEdit['slug']) ?>">
                    <button class="button secondary" type="submit"><?= e($translator->get('admin.niches.delete')) ?></button>
                </form>
            <?php endif; ?>
        <?php endif; ?>
    </section>
</div>
