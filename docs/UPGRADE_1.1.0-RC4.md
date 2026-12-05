# Upgrade to LiveCamForge 1.1.0-RC4

## RC4-fix1: contextual Niches directory

The latest package includes fix1. Upload its files over RC4, preserving config/local.php and storage, then refresh the browser cache. There is no migration and no need to re-save provider choices.

Random no longer displays a scrolling niche bar. Open Niches in the top navigation to choose a niche. In Hybrid mode, arriving from Random adds view=random to the directory URL, so cards return to filtered Random. Arriving from Catalog keeps the existing catalog destinations. Random-only always uses Random destinations. No session or referrer dependency is used.

When a niche is active, a compact summary offers Change (back to the contextual directory) and All niches (clear only the niche). Random gender is preserved through these links, and directory counts use the corresponding Random provider/gender/public-room/geo scope. Next and swipe retain the existing filters. Direct /niches/ visits in Hybrid default to Catalog; explicit Catalog/Random menu links switch experience.

Check Catalog > Niches > card and Random > Niches > card in separate tabs. Then test Change, All niches, gender, Next/swipe and Random-only. PHP/MySQL and actual browser rendering are still not validated in this environment.

## Changes

- Independent Catalog and Random provider visibility in Admin > Appearance > Providers by experience.
- Niches available as Random filters; Next, issue reports and swipe preserve niche and gender.
- Niche and gender changes use normal navigation, keeping URLs shareable and filtering usable without JavaScript. Next/swipe remain AJAX-enhanced.
- Hybrid niche catalog pages link to Random in the same niche.
- In Random-only, the Niches directory links to filtered Random experiences. Existing niche detail URLs also render the corresponding Random experience.
- Shared primary header for Catalog, Niches and Random. Main navigation stays beside the logo; Admin stays separate. Opportunities use a separate bar. Mobile uses the same wrapping header as Catalog.
- Fixed Random-only routing: PHP's multi-argument isset checks ALL keys, not ANY key. The old negated condition swallowed explicit routes, including Niches, branding and media requests.
- Empty Random selections show filters and a recovery link; they do not silently switch to unrelated performers.

## Install over RC3

1. Back up application files and database. Test on a staging copy before production.
2. Upload the contents of the RC4 directory into the existing installation root.
3. Preserve config/local.php and all existing writable storage, especially branding. Do not replace the installation with a clean database or run the installer again.
4. No new database migration is needed from RC3. Provider visibility uses the existing settings table. Earlier releases still require their existing migrations.
5. Refresh the browser cache. In Admin > Appearance, find Providers by experience and save your selections.
6. For the reported setup, leave Jerkmate selected in Catalog and deselect it in Random. LiveJasmin Direct remains unavailable in Random because its embed is incompatible.

## Selection rules

Before the first save, both experiences inherit the legacy single/combined source scope. Random continues to exclude LiveJasmin Direct. Existing logo CSS, provider adapters, synchronization and stored performers are unchanged.

After saving, the two lists are independent and override the legacy catalog single/combined visibility choice. Enable integrations/sync sources in Catalog first; then choose their visibility in Appearance. Newly enabled sources are not automatically added to an explicit selection. Disabling a source removes it from both effective lists, without silently widening either list. If all selected sources become unavailable, visitors see an empty state; choose another source in Appearance.

At least one provider must be selected for every active experience. An unused experience may have an empty list. Appearance reset restores legacy inheritance.

Niches reuse existing configured tag mappings and memberships. No duplicate niche database or new synchronization job is introduced. Only enabled navigation niches appear in the filter bar. Private/geo-restricted rooms and unsupported embeds remain subject to existing eligibility checks. A niche may therefore have no playable Random performer even when its catalog contains performers.

Existing aggregate Random analytics and affiliate click tracking remain in place. This RC does not add a per-niche analytics report or a new event schema. Filtered Random URLs are noindex; hybrid niche catalog pages retain their SEO content.

## Verification status for this package

Executed: Node JavaScript syntax checks, language JSON parsing, Node DOM/fetch fixture regression tests (tests/rc4-js.cjs), source diff review and ZIP integrity check. These do not exercise PHP or MySQL.

Not executed here: PHP lint, PHP smoke/regression tests, live database upgrade/installation, provider playback or rendered browser tests. PHP is not installed and environment permissions prevented installation. Playwright is present but its Chromium executable is absent. Treat this as a test RC, not a production-validated release.

Run on a PHP-capable test environment:

```sh
php tests/smoke.php
php tests/rc4.php
```

Optional frontend fixture test with Node, Playwright and Chromium installed:

```sh
node tests/rc4-browser.cjs
```

Manual checks before production:

- Catalog-only, Hybrid and Random-only, including switching modes and saving Appearance.
- Different provider lists, including a provider enabled only in Random; its player and Join Chat must work.
- Jerkmate in Catalog but never in Random; Direct LiveJasmin still excluded.
- Niches directory, filtered Random, gender plus niche, repeated Next/swipe, empty results and Clear filters.
- Header at desktop/tablet/phone widths, long labels, logo and Opportunities links.
- Existing BongaCams display-name player fix, synchronization, affiliate tracking, branding and media.
- Source disable/re-enable and rejection of empty selections for active modes.
