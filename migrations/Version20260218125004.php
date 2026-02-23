<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20260218125004 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE video_vote ADD video_id INT NOT NULL');
        $this->addSql('ALTER TABLE video_vote ADD CONSTRAINT FK_5D87D8B829C1004E FOREIGN KEY (video_id) REFERENCES video (id)');
        $this->addSql('CREATE INDEX IDX_5D87D8B829C1004E ON video_vote (video_id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE video_vote DROP FOREIGN KEY FK_5D87D8B829C1004E');
        $this->addSql('DROP INDEX IDX_5D87D8B829C1004E ON video_vote');
        $this->addSql('ALTER TABLE video_vote DROP video_id');
    }
}
