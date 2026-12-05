# 1.1.0 - 2026-12-05

- Add configurable, dismissible adblock warning under Appearance. The default shows a notice only when a DOM bait test indicates a possible content blocker; the optional playback-error mode requires a recognized player failure as well.
- Integrate across Catalog, performer pages, Niches and Random Cam without altering provider iframe URLs, player startup or affiliate links. No database schema migration needed.
- Dismissal persists for the browser tab session. English and Italian defaults, custom message support, mobile-friendly styles.
- Detection is heuristic: some blockers will not be detected and cross-origin iframe playback failures generally cannot be observed. Random HLS fatal errors emit a non-invasive event.

# 1.1.0-RC4-fix1 - 2026-09-20

- Remove the scrolling niche selector from Random; show only the active niche with Change and All niches links.
- Preserve Random context through /niches/?view=random in Hybrid mode. Catalog links still open catalog niches; Random-only always opens Random niches.
- Preserve the selected Random gender through the directory and use Random provider/room/geo/gender scope for its counts. Mark contextual directory variants noindex.
- No database migration or provider configuration change. PHP/browser integration tests remain pending; JavaScript fixture checks passed.

# 1.1.0-RC4 - 2026-09-20

- Add independent Catalog/Random provider visibility selections in Appearance with legacy inheritance until first save and fail-closed behavior for unavailable providers.
- Add niche-filtered Random URLs, filter controls and a hybrid niche-to-Random CTA; preserve niche and gender in Next/swipe and fallback requests.
- Fix Random-only route interception caused by the negated multi-key isset check.
- Share primary navigation and Opportunities components between Catalog, Niches and Random; preserve existing brand sizing.
- Add an empty Random state with filter recovery and noindex filtered Random pages.
- Add provider/filter PHP regression tests and JavaScript fixture tests. PHP/MySQL and rendered browser validation remain pending in this build environment; see upgrade notes.
- No new database migration from RC3; synchronization and provider adapters are unchanged.

# 1.1.0-RC3 - 2026-09-19

- Fix BongaCams performer room routing by using the provider `display_name` for model-specific affiliate direct links and embedded chats while preserving the provider username as LiveCamForge's internal identifier.
- No database migration is required from 1.1.0-RC2. Run a BongaCams synchronization after upgrading so stored room URLs are refreshed with the correct display name.
- Bump runtime version to 1.1.0-RC3.

## 1.1.0-RC2
- Fixed Niches directory counters so they use the same online/catalog visibility scope as the niche result pages; counts now match after opening a niche.


- Refined primary public navigation: Catalog, Niches and Random Cam are grouped beside the brand while Admin remains visually separate. follow-up

- Normalize Stripchat hierarchical tags to leaf values.
- Move Niches navigation to the top bar.

# 1.1.0-RC2 - 2026-09-17

- Replace the weak Masturbation starter preset with Big Tits / Big Boobs, using a broader synonym mapping for multiprovider matching.
- Add configurable multi-provider Niches with a dedicated Admin section.
- Add disabled starter niche presets (Feet, BDSM, Femdom, BBW, Latina, Ebony, Blonde, Redhead, Cosplay, Anal, Squirt and Big Tits) that webmasters can edit, delete or replace.
- Add generic and provider-specific tag mappings; matching uses normalized exact tags rather than free-text substring matching.
- Precompute niche-to-performer memberships during provider synchronization and rebuild them when niche configuration changes, keeping public niche pages fast.
- Add `/niches/` discovery directory and `/niches/{slug}/` catalog pages with localized SEO title, H1, meta description, introduction, body and FAQ content.
- Add clean niche canonicals, noindex handling for filtered/paginated variants, minimum-result indexing thresholds and niche sitemap entries.
- Add one-query cached niche live counts and indexed membership lookups to avoid N+1 queries on the public directory.
- Bump runtime version to 1.1.0-RC2.

# 1.1.0-RC1 - 2026-09-04

- Add Catalog, Catalog + Random Cam and Random Cam only display modes.
- Add Random Cam with dynamic online performer selection, AJAX Next, mobile swipe, gender filtering and a 50-performer recent-session exclusion window.
- Reuse provider player and affiliate redirect infrastructure in Random Cam, with LiveJasmin Direct excluded from Random only for embed compatibility.
- Add lightweight Random Cam analytics for views, Next actions, interaction method, elapsed time, gender changes and manual stream-issue reports; Join Chat continues to use existing affiliate click tracking.
- Add responsive Random Cam navigation, including enabled Become a Model and For Webmasters landing links and a compact mobile menu.
- Add collapsible mobile catalog navigation and filters with progressive enhancement.
- Refine Random Cam responsive layout, metadata, tags, CTA behavior and country labels.
- Add migration 027 for Random Cam events and strengthen the smoke test so failures are deterministic even when PHP assertions are disabled.
- Validated clean installation, upgrade from 1.0.1, Catalog/Hybrid/Random-only modes, desktop/mobile behavior, affiliate attribution, manual synchronization and CLI synchronization.

# 1.1.0-dev21

- Increase the per-session Random Cam recent-performer history from 20 to 50 IDs to reduce short-term repeats, with negligible performance impact.

# 1.1.0-dev20

- Collapse the Random Cam top navigation into a compact Menu control on mobile, matching the catalog mobile navigation pattern.
- Keep the desktop Random navigation unchanged and preserve progressive enhancement: links remain available if JavaScript is unavailable.
- Prevent long Random navigation labels from competing with or overlapping the site brand on narrow screens.
- Extend smoke coverage for the Random mobile navigation toggle.

# 1.1.0-dev19

- Keep the existing Become a Model and For Webmasters landing links visible in the Random Cam top navigation when those landings are enabled.
- Applies to both Catalog + Random Cam and Random Cam only without changing landing routing, indexing, sitemap behavior or Random selection logic.
- Extend smoke coverage for the Random navigation links.

# 1.1.0-dev11

- Fix Random page fatal error caused by referring to PerformerCountry from an included template without a file-local namespace import.
- Country localization remains computed in the front controller and in Random AJAX responses.
- Keeps dev8 gender fallback URLs and dedicated Random Join Chat redirect.

# 1.1.0-dev8

- Random Cam gender controls are real URLs plus AJAX enhancement, so filtering still works if AJAX fails.
- Random Join Chat uses a dedicated performer-ID redirect route and keeps affiliate click tracking.
- Random Cam displays localized country names instead of ISO country codes.
- Asset version bumped to dev8 to force fresh Random Cam JS/CSS after deployment.

# 1.1.0-dev4

- Random Cam: iframe-based players are now considered ready on the browser `load` event, avoiding false "player unavailable" overlays on working third-party streams and wrapped widgets. HLS players still use media-level readiness/error detection.

- Fix Random Cam/player false-positive failures: direct cross-origin iframes are considered ready on successful iframe load; only same-origin provider wrappers require explicit postMessage readiness.
- Keep dev2 NEXT/AJAX fallback hardening while preventing auto-skip of healthy direct embeds.

- Fixed Random Cam NEXT with a clean endpoint and full-page fallback.
- Random Cam now auto-skips player failures that can be positively detected.
- Added request timeout and invalid-response handling for Random Cam.

- Added Appearance display modes: Catalog, Catalog + Random Cam, Random Cam only.
- Added first Random Cam implementation with dynamic DB selection, session repeat protection, AJAX Next and mobile swipe.
- Added hybrid catalog-to-random navigation and CTA.
- Random Cam reuses configured catalog providers, performer types, room-status and geo visibility rules.
- Tracking events and final hardening remain for the next development step.

# Changelog

## 1.1.0-dev18 - 2026-09-04

- Port the tested collapsible mobile discovery navigation into the 1.1.0 branch.
- Port the tested collapsible mobile catalog filters with progressive enhancement.
- Remove obsolete Random Catalog CTA title/text fields now that Hybrid mode uses the compact hero button only.
- Make `tests/smoke.php` deterministic when PHP assertions are compiled out and ensure failures return a non-zero exit code.

## 1.1.0-dev17 - 2026-09-04

- Added lightweight Random Cam analytics for views, Next actions, swipe/button method, stream issue reports, gender selection and elapsed viewing time.
- Random analytics use an anonymous session token and do not store IP addresses or other new personal data.
- Analytics failures are non-blocking and cannot prevent Random Cam navigation.


All notable public release changes to LiveCamForge are documented here.

## 1.0.1 - 2026-08-31

- Completed the canonical documentation audit against the 1.0.1 codebase.
- Added the dedicated Public Demo mode documentation and lifecycle guidance.
- Added opt-in Public Demo mode with two fictional local providers and 80 fictional performer profiles.
- Public Demo blocks real provider credentials, postbacks and recruitment integrations server-side.
- Public Demo disables sitemap output, applies noindex safeguards and provides an Admin reset action.
- Normal installations remain unchanged when Demo mode is disabled.
- No database migration is required from 1.0.0.

## 1.0.0 - 2026-08-31

- First stable LiveCamForge release.
- Includes the multi-provider discovery engine, provider integrations, public performer pages, configurable player modes and affiliate redirects.
- Includes SEO landings, performer recruitment, optional webmaster recruitment, sitemap/robots handling and multilingual public UI.
- Includes Admin configuration, manual and scheduled synchronization, conversion/postback tooling, security hardening, caching and performance diagnostics.
- Includes the browser installer and shared-hosting deployment workflow.
- Validated on a real shared-hosting deployment before promotion to stable.
- No database migration is required from 0.99.0 RC3.

## Pre-1.0 development

LiveCamForge went through an internal 0.x development and release-candidate cycle before the first public stable release. Historical internal micro-release upgrade notes are intentionally not shipped with the public repository; Git history and stable release notes are the public source of change history from 1.0 onward.
