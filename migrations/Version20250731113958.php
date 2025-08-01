<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20250731113958 extends AbstractMigration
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
                user_id VARCHAR(255) NOT NULL,
                reward_id VARCHAR(255) NOT NULL,
                INDEX IDX_CD0D8DB39D86650F (user_id),
                INDEX IDX_CD0D8DB31898C50B (reward_id),
                PRIMARY KEY(id)
            ) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB
        ');
        $this->addSql('
            ALTER TABLE reward_history
                ADD CONSTRAINT FK_CD0D8DB39D86650F FOREIGN KEY (user_id) REFERENCES user (id)
        ');
        $this->addSql('
            ALTER TABLE reward_history
                ADD CONSTRAINT FK_CD0D8DB31898C50B FOREIGN KEY (reward_id) REFERENCES reward (id)
        ');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE reward_history DROP FOREIGN KEY FK_CD0D8DB39D86650F');
        $this->addSql('ALTER TABLE reward_history DROP FOREIGN KEY FK_CD0D8DB31898C50B');
        $this->addSql('DROP TABLE reward_history');
    }
}
