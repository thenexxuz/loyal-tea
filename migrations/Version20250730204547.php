<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20250730204547 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('
            CREATE TABLE reward (
                id CHAR(36) NOT NULL PRIMARY KEY DEFAULT (UUID()),
                name VARCHAR(255) NOT NULL,
                description TEXT NULL,
                point_amt INT UNSIGNED NOT NULL,
                enabled BOOLEAN NOT NULL,
                multiple BOOLEAN NOT NULL DEFAULT true
            ) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB
        ');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('DROP TABLE reward');
        $this->addSql('ALTER TABLE user CHANGE id id CHAR(36) DEFAULT \'uuid()\' NOT NULL, CHANGE loyalty_points loyalty_points BIGINT UNSIGNED DEFAULT 0 NOT NULL, CHANGE created_at created_at DATETIME DEFAULT CURRENT_TIMESTAMP');
    }
}
