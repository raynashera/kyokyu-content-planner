use defaultdb;

CREATE TABLE content (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    platform VARCHAR(100) NOT NULL,
    content_type VARCHAR(100) NOT NULL,
    status VARCHAR(50) NOT NULL,
    publish_date DATE NOT NULL,
    priority_level INT NOT NULL,
    notes TEXT
);

INSERT INTO content (title, platform, content_type, status, publish_date, priority_level, notes)
VALUES 
('Spring Promo Video', 'YouTube', 'Video', 'Draft', '2025-04-15', 2, 'Will film with DSLR.'),
('April Newsletter', 'Blog', 'Article', 'Scheduled', '2025-04-20', 1, 'Needs review.'),
('Earth Day Post', 'Instagram', 'Post', 'Posted', '2025-04-01', 3, 'Went viral!'),
('Behind the Scenes', 'YouTube', 'Reel', 'Draft', '2025-05-01', 2, 'Bloopers from the shoot.');

select * from content;
