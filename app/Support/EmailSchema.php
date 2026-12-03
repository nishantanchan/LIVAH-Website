<?php
declare(strict_types=1);

namespace App\Support;

use App\Core\Database;
use App\Models\Setting;

/**
 * Creates the email tables the first time they are needed, so no manual
 * database import is required on the live server. Safe to call on every request.
 */
final class EmailSchema
{
    private const VERSION = '1';

    public static function ensure(): void
    {
        if (Setting::get('email_schema') === self::VERSION) {
            return;
        }

        $opts = 'ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci';
        Database::run("CREATE TABLE IF NOT EXISTS email_templates (
            id         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            name       VARCHAR(120) NOT NULL,
            subject    VARCHAR(250) NOT NULL,
            body       MEDIUMTEXT NOT NULL,
            created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
            updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
        ) $opts");
        Database::run("CREATE TABLE IF NOT EXISTS email_campaigns (
            id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            subject     VARCHAR(250) NOT NULL,
            body        MEDIUMTEXT NOT NULL,
            audience    TEXT NULL,
            status      ENUM('sending','paused','sent','cancelled') NOT NULL DEFAULT 'sending',
            total       INT UNSIGNED NOT NULL DEFAULT 0,
            created_by  VARCHAR(120) NOT NULL DEFAULT '',
            created_at  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
            finished_at DATETIME NULL
        ) $opts");
        Database::run("CREATE TABLE IF NOT EXISTS email_queue (
            id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            campaign_id INT UNSIGNED NOT NULL,
            email       VARCHAR(190) NOT NULL,
            vars        TEXT NOT NULL,
            status      ENUM('pending','sending','sent','failed','skipped') NOT NULL DEFAULT 'pending',
            claim       CHAR(16) NULL,
            claimed_at  DATETIME NULL,
            error       VARCHAR(255) NOT NULL DEFAULT '',
            sent_at     DATETIME NULL,
            UNIQUE KEY uq_queue_recipient (campaign_id, email),
            KEY idx_queue_status (campaign_id, status),
            CONSTRAINT fk_queue_campaign FOREIGN KEY (campaign_id) REFERENCES email_campaigns (id) ON DELETE CASCADE
        ) $opts");
        Database::run("CREATE TABLE IF NOT EXISTS email_unsubscribes (
            email      VARCHAR(190) PRIMARY KEY,
            created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
        ) $opts");
        Database::run("CREATE TABLE IF NOT EXISTS email_log (
            id         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            kind       VARCHAR(20) NOT NULL,
            to_email   VARCHAR(190) NOT NULL,
            subject    VARCHAR(250) NOT NULL,
            ok         TINYINT(1) NOT NULL,
            error      VARCHAR(255) NOT NULL DEFAULT '',
            created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
            KEY idx_log_created (created_at)
        ) $opts");

        $hasConsent = (bool) Database::value(
            "SELECT 1 FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'enquiries' AND COLUMN_NAME = 'marketing_consent'"
        );
        if (!$hasConsent) {
            Database::run('ALTER TABLE enquiries ADD COLUMN marketing_consent TINYINT(1) NOT NULL DEFAULT 0 AFTER message');
        }

        Setting::set('email_schema', self::VERSION);
    }
}
