<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20261214220001 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE cms_field RENAME INDEX idx_cms_page TO IDX_7586DE74C4663E4');
        $this->addSql('ALTER TABLE cms_field RENAME INDEX idx_cms_media TO IDX_7586DE74EA9FDD75');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE cms_field RENAME INDEX idx_7586de74ea9fdd75 TO IDX_CMS_MEDIA');
        $this->addSql('ALTER TABLE cms_field RENAME INDEX idx_7586de74c4663e4 TO IDX_CMS_PAGE');
    }
}
