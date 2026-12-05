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

INSERT IGNORE INTO niches (slug, enabled, indexable, show_in_navigation, minimum_results, sort_order, mappings_json, content_json) VALUES
('feet',0,0,1,8,10,'{"generic":["feet","foot","foot-fetish","footfetish"]}','{"en":{"title":"Live Feet Cams","heading":"Live Feet Cams","description":"Browse live feet cams from multiple webcam platforms and discover performers online now.","eyebrow":"Niche","intro":"Explore live performers associated with feet and foot-fetish content across the enabled webcam providers.","body":"","faq":[]}}'),
('bdsm',0,0,1,8,20,'{"generic":["bdsm","bondage","dominance","submission","domination"]}','{"en":{"title":"Live BDSM Cams","heading":"Live BDSM Cams","description":"Discover live BDSM cams from multiple webcam platforms in one place.","eyebrow":"Niche","intro":"Browse performers associated with BDSM, bondage, dominance and submission who are live across the enabled providers.","body":"","faq":[]}}'),
('femdom',0,0,1,8,30,'{"generic":["femdom","fem-dom","dominatrix","female-domination"]}','{"en":{"title":"Live Femdom Cams","heading":"Live Femdom Cams","description":"Browse live femdom performers across multiple webcam platforms.","eyebrow":"Niche","intro":"Discover performers associated with femdom and female domination who are currently live across the enabled providers.","body":"","faq":[]}}'),
('bbw',0,0,1,8,40,'{"generic":["bbw","big-beautiful-women","curvy"]}','{"en":{"title":"Live BBW Cams","heading":"Live BBW Cams","description":"Browse live BBW cams from multiple webcam platforms and find performers online now.","eyebrow":"Niche","intro":"Explore BBW and curvy performers currently live across the webcam providers enabled on this site.","body":"","faq":[]}}'),
('latina',0,0,1,8,50,'{"generic":["latina","latin","latino"]}','{"en":{"title":"Live Latina Cams","heading":"Live Latina Cams","description":"Discover Latina performers live across multiple webcam platforms.","eyebrow":"Niche","intro":"Browse Latina and Latin performers who are currently live across the enabled webcam providers.","body":"","faq":[]}}'),
('ebony',0,0,1,8,60,'{"generic":["ebony","black"]}','{"en":{"title":"Live Ebony Cams","heading":"Live Ebony Cams","description":"Browse live ebony cams across multiple webcam platforms.","eyebrow":"Niche","intro":"Discover ebony performers currently live across the webcam providers enabled on this site.","body":"","faq":[]}}'),
('blonde',0,0,1,8,70,'{"generic":["blonde","blond","blonde-hair"]}','{"en":{"title":"Live Blonde Cams","heading":"Live Blonde Cams","description":"Browse blonde webcam performers live across multiple platforms.","eyebrow":"Niche","intro":"Discover blonde performers currently online across the enabled webcam providers.","body":"","faq":[]}}'),
('redhead',0,0,1,8,80,'{"generic":["redhead","redheads","red-hair","ginger"]}','{"en":{"title":"Live Redhead Cams","heading":"Live Redhead Cams","description":"Browse live redhead webcam performers from multiple platforms.","eyebrow":"Niche","intro":"Discover redhead and red-haired performers currently live across the enabled webcam providers.","body":"","faq":[]}}'),
('cosplay',0,0,1,8,90,'{"generic":["cosplay","costume","roleplay"]}','{"en":{"title":"Live Cosplay Cams","heading":"Live Cosplay Cams","description":"Discover live cosplay webcam performers across multiple platforms.","eyebrow":"Niche","intro":"Browse performers associated with cosplay, costumes and roleplay who are currently live across the enabled providers.","body":"","faq":[]}}'),
('anal',0,0,1,8,100,'{"generic":["anal","anal-sex"]}','{"en":{"title":"Live Anal Cams","heading":"Live Anal Cams","description":"Browse live anal cams from multiple webcam platforms in one place.","eyebrow":"Niche","intro":"Discover performers associated with anal content who are currently live across the enabled webcam providers.","body":"","faq":[]}}'),
('squirt',0,0,1,8,110,'{"generic":["squirt","squirting"]}','{"en":{"title":"Live Squirt Cams","heading":"Live Squirt Cams","description":"Browse live squirt cams across multiple webcam platforms.","eyebrow":"Niche","intro":"Discover performers associated with squirt and squirting content who are currently live across the enabled providers.","body":"","faq":[]}}'),
('big-tits',0,0,1,8,120,'{"generic":["big-tits","bigtits","big-boobs","bigboobs","large-breasts","huge-tits","huge-boobs"]}','{"en":{"title":"Live Big Tits Cams","heading":"Live Big Tits Cams","description":"Browse live big tits and big boobs webcam performers across multiple platforms.","eyebrow":"Niche","intro":"Discover performers associated with big tits and big boobs who are currently live across the enabled webcam providers.","body":"","faq":[]}}');
