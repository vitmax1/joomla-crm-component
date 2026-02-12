CREATE TABLE IF NOT EXISTS `#__crm_companies` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `name` VARCHAR(255) NOT NULL,
    `current_stage` VARCHAR(20) NOT NULL DEFAULT 'C0',
    `discovery_data` JSON DEFAULT NULL,
    `demo_scheduled_at` DATETIME DEFAULT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX `idx_stage` (`current_stage`)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS `#__crm_events` (
    `id` BIGINT AUTO_INCREMENT PRIMARY KEY,
    `company_id` INT NOT NULL,
    `event_type` VARCHAR(50) NOT NULL,
    `comment` TEXT,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX `idx_company_id` (`company_id`),
    INDEX `idx_event_type` (`event_type`),
    FOREIGN KEY (`company_id`) REFERENCES `#__crm_companies`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB;