# Upgrade to LiveCamForge 1.1.0-RC3

RC3 fixes BongaCams model-specific room routing. BongaCams/BongaCash expects the public model display name in the `models[]` parameter used by direct links and embedded chats. LiveCamForge now uses `display_name` for those provider-facing URLs while keeping the provider username as the internal performer identifier.

1. Back up the application files and database.
2. Replace the application files with the RC3 build while preserving `config/local.php` and writable storage content.
3. No database migration is required from RC2.
4. Run a BongaCams synchronization after deployment so existing `room_url` values are refreshed.
5. Verify a BongaCams performer page opens the requested performer directly in the embedded player and that the external room link reaches the same performer.
