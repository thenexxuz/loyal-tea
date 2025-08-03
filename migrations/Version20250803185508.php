<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20250803185508 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('
            CREATE TABLE reward_history (
                id INT AUTO_INCREMENT NOT NULL,
                user_id CHAR(36) NOT NULL COMMENT \'(DC2Type:guid)\',
                reward_id CHAR(36) NOT NULL COMMENT \'(DC2Type:guid)\',
                created_at DATETIME NOT NULL COMMENT \'(DC2Type:datetime_immutable)\' DEFAULT CURRENT_TIMESTAMP,
                INDEX IDX_CD0D8DB3A76ED395 (user_id),
                INDEX IDX_CD0D8DB3E466ACA1 (reward_id),
                PRIMARY KEY(id)
            ) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB
        ');
        $this->addSql('ALTER TABLE reward_history ADD CONSTRAINT FK_CD0D8DB3A76ED395 FOREIGN KEY (user_id) REFERENCES user (id)');
        $this->addSql('ALTER TABLE reward_history ADD CONSTRAINT FK_CD0D8DB3E466ACA1 FOREIGN KEY (reward_id) REFERENCES reward (id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE reward_history DROP FOREIGN KEY FK_CD0D8DB3A76ED395');
        $this->addSql('ALTER TABLE reward_history DROP FOREIGN KEY FK_CD0D8DB3E466ACA1');
        $this->addSql('DROP TABLE reward_history');
    }
}
