-- ============================================
-- BugTracker - Physical Database Schema
-- ============================================

DROP TABLE IF EXISTS ticket;
DROP TABLE IF EXISTS category;
DROP TABLE IF EXISTS user;

CREATE TABLE user (
    id_user INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(255) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    name VARCHAR(100) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_email (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE category (
    id_category INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(100) NOT NULL UNIQUE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE ticket (
    id_ticket INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    description TEXT,
    priority TINYINT NOT NULL DEFAULT 1 COMMENT '0=low, 1=standard, 2=high',
    status TINYINT NOT NULL DEFAULT 0 COMMENT '0=open, 1=in progress, 2=closed',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    resolved_at TIMESTAMP NULL DEFAULT NULL,
    id_category INT NOT NULL,
    id_creator INT NOT NULL,
    id_assignee INT NULL DEFAULT NULL,
    
    CONSTRAINT fk_ticket_category 
        FOREIGN KEY (id_category) REFERENCES category(id_category) 
        ON DELETE RESTRICT ON UPDATE CASCADE,
    CONSTRAINT fk_ticket_creator 
        FOREIGN KEY (id_creator) REFERENCES user(id_user) 
        ON DELETE RESTRICT ON UPDATE CASCADE,
    CONSTRAINT fk_ticket_assignee 
        FOREIGN KEY (id_assignee) REFERENCES user(id_user) 
        ON DELETE SET NULL ON UPDATE CASCADE,
    
    INDEX idx_status (status),
    INDEX idx_priority (priority),
    INDEX idx_category (id_category),
    INDEX idx_creator (id_creator),
    INDEX idx_assignee (id_assignee)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Initial data
INSERT INTO category (title) VALUES ('Front-end'), ('Back-end'), ('Infrastructure');

-- Password is: 123456
INSERT INTO user (email, password, name) VALUES 
    ('admin@bugtracker.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Admin User');

INSERT INTO ticket (title, description, priority, status, id_category, id_creator, id_assignee, created_at, resolved_at) VALUES 
    ('Login button not responsive on mobile', 'The login button does not work properly on iOS devices', 2, 0, 1, 1, NULL, '2025-01-05 10:30:00', NULL),
    ('Database connection timeout', 'API calls fail after 30 seconds', 2, 1, 2, 1, 1, '2025-01-04 14:20:00', NULL),
    ('Footer alignment issue', 'Footer not aligned on tablets', 0, 2, 1, 1, 1, '2025-01-03 09:15:00', '2025-01-04 16:30:00'),
    ('Server deployment fails', 'Docker container fails to start', 2, 1, 3, 1, 1, '2025-01-06 08:00:00', NULL),
    ('User profile image upload error', 'Cannot upload images > 2MB', 1, 0, 2, 1, NULL, '2025-01-06 11:45:00', NULL),
    ('Navigation menu overlaps content', 'Mobile nav covers page content', 1, 1, 1, 1, 1, '2025-01-05 13:30:00', NULL),
    ('SSL certificate expired', 'Security warning shown', 2, 2, 3, 1, 1, '2025-01-02 07:00:00', '2025-01-02 09:30:00'),
    ('Search returns no results', 'Search bar not working', 1, 0, 2, 1, NULL, '2025-01-07 10:00:00', NULL),
    ('Color contrast accessibility', 'Text does not meet WCAG AA', 0, 0, 1, 1, NULL, '2025-01-06 15:20:00', NULL),
    ('Load balancer error', 'Traffic not distributed evenly', 1, 2, 3, 1, 1, '2025-01-01 12:00:00', '2025-01-03 14:00:00');
