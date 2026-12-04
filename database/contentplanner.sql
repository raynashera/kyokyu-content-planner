-- KyoKyu Content Planner: struktur tabel dan data contoh
-- Impor lewat phpMyAdmin (tab Import) atau: mysql -u root -p < database/contentplanner.sql

CREATE DATABASE IF NOT EXISTS contentplanner CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE contentplanner;

DROP TABLE IF EXISTS content;

CREATE TABLE content (
    id             INT AUTO_INCREMENT PRIMARY KEY,
    title          VARCHAR(255) NOT NULL,
    platform       VARCHAR(100) NOT NULL,
    content_type   VARCHAR(100) NOT NULL,
    status         VARCHAR(50)  NOT NULL,
    publish_date   DATE         NOT NULL,
    priority_level INT          NOT NULL,
    notes          TEXT,
    CONSTRAINT chk_content_status CHECK (status IN ('Draft', 'Scheduled', 'Posted')),
    CONSTRAINT chk_content_priority CHECK (priority_level BETWEEN 1 AND 5)
) ENGINE = InnoDB;

INSERT INTO content (title, platform, content_type, status, publish_date, priority_level, notes) VALUES
('Spring Promo Video', 'YouTube', 'Video', 'Draft', '2025-04-15', 2, 'Will film with DSLR.'),
('April Newsletter', 'Blog', 'Article', 'Scheduled', '2025-04-20', 1, 'Needs review.'),
('Earth Day Post', 'Instagram', 'Post', 'Posted', '2025-04-01', 3, 'Went viral!'),
('Behind the Scenes', 'YouTube', 'Reel', 'Draft', '2025-05-01', 2, 'Bloopers from the shoot.'),
('Holiday Gift Guide', 'Instagram', 'Carousel', 'Posted', '2026-12-02', 1, 'Collab with 3 local brands.'),
('Behind the Desk', 'TikTok', 'Reel', 'Draft', '2026-12-10', 3, NULL),
('December Newsletter', 'Blog', 'Article', 'Scheduled', '2026-12-15', 2, 'Needs final proofread.'),
('Product Teaser', 'Instagram', 'Story', 'Scheduled', '2026-12-18', 2, 'Use countdown sticker.'),
('Hiring Announcement', 'LinkedIn', 'Post', 'Draft', '2026-12-21', 4, 'Waiting for HR approval.'),
('Year in Review', 'YouTube', 'Video', 'Scheduled', '2026-12-28', 1, 'Script done, editing in progress.'),
('New Year Countdown', 'TikTok', 'Reel', 'Draft', '2026-12-31', 2, 'Trending audio to be decided.'),
('January Content Plan', 'Blog', 'Article', 'Draft', '2027-01-06', 5, NULL);
