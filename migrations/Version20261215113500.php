<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20261215113500 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Store daily public page views and sign-ins without visitor identifiers';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('CREATE TABLE daily_usage (
            date_key VARCHAR(10) NOT NULL,
            page_views INT DEFAULT 0 NOT NULL,
            sign_ins INT DEFAULT 0 NOT NULL,
            PRIMARY KEY(date_key)
        ) DEFAULT CHARACTER SET utf8mb4');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('DROP TABLE daily_usage');
    }
}
