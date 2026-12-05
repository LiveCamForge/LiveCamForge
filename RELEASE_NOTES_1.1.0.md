# LiveCamForge 1.1.0 - Stable Release

Released: 2026-12-05

## Highlights

- Configurable, dismissible adblock compatibility notice under Admin > Appearance.
- Optional warning triggered by detectable playback errors, with cross-origin iframe limitations.
- Independent provider selection for Catalog and Random Cam.
- Niche-filtered Random Cam with preserved selection and improved niche navigation in Hybrid and Random-only modes.
- Refined shared navigation, mobile usability and performer discovery flows.
- Existing provider integrations and affiliate redirects remain configurable.

## Upgrade

Back up the database, `config/local.php` and writable storage before replacing files. Preserve existing configuration and uploads. See `docs/UPGRADING.md` and `docs/UPGRADE_1.1.0.md`. The adblock-notice addition does not require a database migration. Existing installations must review all release upgrades since their installed version.

## Verification

CLI smoke test, RC4 PHP/JavaScript regression checks and adblock-notice JavaScript tests passed in the packaging environment. The adblock warning and stream playback were separately tested by the project owner on CamCasual and Camasturbate. Third-party APIs and publisher account availability can change; not all providers were exhaustively tested for this release.

## Note

An adblock notice indicates a possible content blocker. It does not force visitors to disable one. Detection is heuristic and embedded iframe errors may not be observable.
