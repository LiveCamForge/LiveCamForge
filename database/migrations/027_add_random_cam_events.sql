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
