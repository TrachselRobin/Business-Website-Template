<?php
namespace DoctrineMigrations;
use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;
final class Version20261214220000 extends AbstractMigration {
 public function up(Schema $schema): void {
 $this->addSql('CREATE TABLE cms_page (id VARCHAR(80) NOT NULL, name VARCHAR(160) NOT NULL, PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4');
 $this->addSql('CREATE TABLE cms_media (id VARCHAR(80) NOT NULL, mime VARCHAR(100) NOT NULL, size INT NOT NULL, PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4');
 $this->addSql('CREATE TABLE cms_field (id VARCHAR(64) NOT NULL, page_id VARCHAR(80) NOT NULL, media_id VARCHAR(80) DEFAULT NULL, component_key VARCHAR(80) NOT NULL, field_key VARCHAR(80) NOT NULL, type VARCHAR(12) NOT NULL, value JSON DEFAULT NULL, INDEX IDX_CMS_PAGE (page_id), INDEX IDX_CMS_MEDIA (media_id), PRIMARY KEY(id), FOREIGN KEY (page_id) REFERENCES cms_page(id) ON DELETE CASCADE, FOREIGN KEY (media_id) REFERENCES cms_media(id)) DEFAULT CHARACTER SET utf8mb4');
 }
 public function down(Schema $schema): void { $this->addSql('DROP TABLE cms_field'); $this->addSql('DROP TABLE cms_media'); $this->addSql('DROP TABLE cms_page'); }
}
