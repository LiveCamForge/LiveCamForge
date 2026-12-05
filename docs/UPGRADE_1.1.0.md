# Upgrade to 1.1.0

Upload the release over your existing installation while preserving your local configuration and writable directories (see UPGRADING.md). No schema migration is introduced by the adblock notice.

In Admin > Appearance, review Adblock notice. It is enabled by default on a fresh or upgraded install. Select the recommended detection mode or switch it off. Warning dismissal lasts for the browser tab session.

The DOM detection is heuristic and cannot inspect cross-origin iframe content. The playback-error-only mode can react only to errors surfaced by LiveCamForge players, so it is less reliable for embedded provider players. The notice never blocks playback.

Before publication, smoke-test desktop/mobile on each configured provider, with and without a blocker, and check integrations against the provider's latest requirements (especially Stripcash Player after the legacy HLS deprecation).
