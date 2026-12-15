<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20261215130000 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Add navigation paths and ordered layouts while keeping existing home field keys';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('ALTER TABLE cms_page ADD slug VARCHAR(80) DEFAULT NULL, ADD layouts JSON DEFAULT NULL');
        $this->addSql("INSERT INTO cms_page (id, name) SELECT 'home', 'Startseite'
            WHERE NOT EXISTS (SELECT 1 FROM cms_page WHERE id = 'home')");
        $this->addSql("UPDATE cms_page SET slug = '', layouts = JSON_ARRAY(
            JSON_OBJECT('key', 'about_company', 'type', 'test'),
            JSON_OBJECT('key', 'our_team', 'type', 'test')
        ) WHERE id = 'home'");
        $this->addSql('CREATE UNIQUE INDEX UNIQ_D39C1B5D989D9B62 ON cms_page (slug)');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('ALTER TABLE cms_page DROP INDEX UNIQ_D39C1B5D989D9B62, DROP slug, DROP layouts');
    }
}
