<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20261127105622 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE messenger_messages (id BIGINT AUTO_INCREMENT NOT NULL, body LONGTEXT NOT NULL, headers LONGTEXT NOT NULL, queue_name VARCHAR(190) NOT NULL, created_at DATETIME NOT NULL, available_at DATETIME NOT NULL, delivered_at DATETIME DEFAULT NULL, INDEX IDX_75EA56E0FB7336F0E3BD61CE16BA31DBBF396750 (queue_name, available_at, delivered_at, id), PRIMARY KEY (id))');

        $this->addSql('CREATE TABLE room (code VARCHAR(8) NOT NULL, theme VARCHAR(50) DEFAULT NULL, created_on DATETIME NOT NULL, accessed_on DATETIME NOT NULL, PRIMARY KEY (code)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci`');
        $this->addSql('CREATE TABLE guest (id INT AUTO_INCREMENT NOT NULL, room_code VARCHAR(8) DEFAULT NULL, name VARCHAR(100) NOT NULL, icon VARCHAR(32) CHARACTER SET utf8mb4 DEFAULT NULL COLLATE `utf8mb4_unicode_ci`, is_host TINYINT NOT NULL, active_on DATETIME NOT NULL, PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci`');
        $this->addSql('CREATE TABLE round (id INT AUTO_INCREMENT NOT NULL, room_code VARCHAR(8) DEFAULT NULL, nr SMALLINT NOT NULL, name VARCHAR(100) DEFAULT NULL, is_active TINYINT NOT NULL, estimates JSON DEFAULT NULL, PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci`');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('DROP TABLE messenger_messages');

        $this->addSql('DROP TABLE round');
        $this->addSql('DROP TABLE guest');
        $this->addSql('DROP TABLE room');
    }
}
