<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20250801163500 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE reward CHANGE id id CHAR(36) NOT NULL COMMENT \'(DC2Type:guid)\', CHANGE description description VARCHAR(255) DEFAULT NULL, CHANGE point_amt point_amt INT NOT NULL, CHANGE multiple multiple TINYINT(1) NOT NULL');
        $this->addSql('ALTER TABLE reward_history CHANGE user_id user_id CHAR(36) NOT NULL COMMENT \'(DC2Type:guid)\', CHANGE reward_id reward_id CHAR(36) NOT NULL COMMENT \'(DC2Type:guid)\'');
        $this->addSql('ALTER TABLE reward_history RENAME INDEX idx_cd0d8db39d86650f TO IDX_CD0D8DB3A76ED395');
        $this->addSql('ALTER TABLE reward_history RENAME INDEX idx_cd0d8db31898c50b TO IDX_CD0D8DB3E466ACA1');
        $this->addSql('ALTER TABLE user CHANGE id id CHAR(36) NOT NULL COMMENT \'(DC2Type:guid)\', CHANGE loyalty_points loyalty_points BIGINT NOT NULL, CHANGE created_at created_at DATETIME NOT NULL');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE reward CHANGE id id CHAR(36) DEFAULT \'uuid()\' NOT NULL, CHANGE point_amt point_amt INT UNSIGNED NOT NULL, CHANGE description description TEXT DEFAULT NULL, CHANGE multiple multiple TINYINT(1) DEFAULT 1 NOT NULL');
        $this->addSql('ALTER TABLE user CHANGE id id CHAR(36) DEFAULT \'uuid()\' NOT NULL, CHANGE loyalty_points loyalty_points BIGINT UNSIGNED DEFAULT 0 NOT NULL, CHANGE created_at created_at DATETIME DEFAULT CURRENT_TIMESTAMP');
        $this->addSql('ALTER TABLE reward_history CHANGE user_id user_id VARCHAR(255) NOT NULL, CHANGE reward_id reward_id VARCHAR(255) NOT NULL');
        $this->addSql('ALTER TABLE reward_history RENAME INDEX idx_cd0d8db3a76ed395 TO IDX_CD0D8DB39D86650F');
        $this->addSql('ALTER TABLE reward_history RENAME INDEX idx_cd0d8db3e466aca1 TO IDX_CD0D8DB31898C50B');
    }
}
