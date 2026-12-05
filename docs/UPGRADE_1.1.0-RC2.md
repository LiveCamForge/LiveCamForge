# Upgrade to LiveCamForge 1.1.0-RC2

RC2 adds configurable Niches and migration `028_add_niches.sql`.

1. Back up the database and application files.
2. Replace the application files with the RC2 build while preserving `config/local.php` and writable storage content.
3. Open the site or Admin once; the normal migrator creates the niche tables and disabled starter presets.
4. Open **Admin → Niches**, review the tag mappings and localized SEO copy, then enable only the niches you want to publish.
5. Saving a niche rebuilds current online memberships immediately. Normal provider syncs keep memberships updated afterwards.

Starter presets are intentionally disabled and non-indexable. Enabling a niche does not automatically make it indexable; review its SEO fields and minimum-results threshold first.
