CREATE TABLE IF NOT EXISTS performers (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    provider VARCHAR(50) NOT NULL,
    provider_id VARCHAR(190) NOT NULL,
    username VARCHAR(190) NOT NULL,
    display_name VARCHAR(190) NOT NULL,
    gender VARCHAR(30) NULL,
    age TINYINT UNSIGNED NULL,
    image_url TEXT NULL,
    preview_url TEXT NULL,
    room_url TEXT NOT NULL,
    viewers INT UNSIGNED NOT NULL DEFAULT 0,
    tags_json JSON NOT NULL,
    is_online TINYINT(1) NOT NULL DEFAULT 1,
    last_seen_at DATETIME NOT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY uq_provider_performer (provider, provider_id),
    INDEX idx_online_viewers (is_online, viewers),
    INDEX idx_gender (gender)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS settings (
    setting_key VARCHAR(190) PRIMARY KEY,
    setting_value TEXT NULL,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS performer_geo_blocks (
    provider VARCHAR(50) NOT NULL,
    provider_id VARCHAR(190) NOT NULL,
    country_code VARCHAR(8) NOT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (provider, provider_id, country_code),
    INDEX idx_geo_block_code (country_code, provider),
    CONSTRAINT fk_geo_block_performer
        FOREIGN KEY (provider, provider_id)
        REFERENCES performers (provider, provider_id)
        ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS conversion_sync_runs (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    provider VARCHAR(50) NOT NULL,
    trigger_source VARCHAR(20) NOT NULL,
    status VARCHAR(20) NOT NULL,
    received_count INT UNSIGNED NULL,
    inserted_count INT UNSIGNED NULL,
    duplicate_count INT UNSIGNED NULL,
    attributed_count INT UNSIGNED NULL,
    duration_ms BIGINT UNSIGNED NULL,
    error_message TEXT NULL,
    started_at DATETIME NOT NULL,
    finished_at DATETIME NULL,
    INDEX idx_conversion_sync_provider_started (provider, started_at),
    INDEX idx_conversion_sync_status_started (status, started_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS sync_runs (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    provider VARCHAR(50) NOT NULL,
    trigger_source VARCHAR(20) NOT NULL,
    status VARCHAR(20) NOT NULL,
    imported_count INT UNSIGNED NULL,
    duration_ms BIGINT UNSIGNED NULL,
    error_message TEXT NULL,
    started_at DATETIME NOT NULL,
    finished_at DATETIME NULL,
    INDEX idx_sync_provider_started (provider, started_at),
    INDEX idx_sync_status_started (status, started_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


CREATE TABLE IF NOT EXISTS random_cam_events (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    session_key CHAR(32) NOT NULL,
    performer_id BIGINT UNSIGNED NULL,
    provider VARCHAR(50) NULL,
    provider_id VARCHAR(190) NULL,
    event_type VARCHAR(30) NOT NULL,
    method VARCHAR(30) NULL,
    gender_filter VARCHAR(30) NULL,
    elapsed_ms INT UNSIGNED NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_random_events_created (created_at),
    INDEX idx_random_events_type_created (event_type, created_at),
    INDEX idx_random_events_provider_created (provider, created_at),
    INDEX idx_random_events_session_created (session_key, created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


CREATE TABLE IF NOT EXISTS niches (
    slug VARCHAR(61) PRIMARY KEY,
    enabled TINYINT(1) NOT NULL DEFAULT 0,
    indexable TINYINT(1) NOT NULL DEFAULT 0,
    show_in_navigation TINYINT(1) NOT NULL DEFAULT 1,
    minimum_results SMALLINT UNSIGNED NOT NULL DEFAULT 8,
    sort_order SMALLINT UNSIGNED NOT NULL DEFAULT 100,
    mappings_json JSON NOT NULL,
    content_json JSON NOT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_niche_visibility (enabled, indexable, sort_order)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS niche_performers (
    niche_slug VARCHAR(61) NOT NULL,
    provider VARCHAR(64) NOT NULL,
    provider_id VARCHAR(191) NOT NULL,
    PRIMARY KEY (niche_slug, provider, provider_id),
    INDEX idx_niche_performer_lookup (provider, provider_id, niche_slug),
    CONSTRAINT fk_niche_performers_niche FOREIGN KEY (niche_slug) REFERENCES niches(slug) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
