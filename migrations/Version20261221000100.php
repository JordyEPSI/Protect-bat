<?php
namespace DoctrineMigrations;
use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;
final class Version20261221000100 extends AbstractMigration
{
 public function getDescription(): string { return 'Initial ProtectBat schema, MySQL and SQLite'; }
 public function up(Schema $schema): void {
  $platform = $this->connection->getDatabasePlatform();
  if ($platform instanceof \Doctrine\DBAL\Platforms\MySQLPlatform) {
   $this->addSql('CREATE TABLE chantier (id INT AUTO_INCREMENT NOT NULL, slug VARCHAR(255) NOT NULL, titre VARCHAR(255) NOT NULL, ville VARCHAR(255) NOT NULL, annee INT NOT NULL, description LONGTEXT NOT NULL, travaux LONGTEXT DEFAULT NULL, resistance_thermique VARCHAR(255) DEFAULT NULL, duree VARCHAR(255) DEFAULT NULL, points_singuliers LONGTEXT DEFAULT NULL, resultats LONGTEXT DEFAULT NULL, avant_creation TINYINT NOT NULL, publie TINYINT NOT NULL, created_at DATETIME NOT NULL, updated_at DATETIME NOT NULL, couverture_id INT DEFAULT NULL, UNIQUE INDEX UNIQ_636F27F6989D9B62 (slug), INDEX IDX_636F27F63F0A9AF5 (couverture_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci ENGINE = InnoDB');
   $this->addSql('CREATE TABLE chantier_prestation (chantier_id INT NOT NULL, prestation_id INT NOT NULL, INDEX IDX_23CA237ED0C0049D (chantier_id), INDEX IDX_23CA237E9E45C554 (prestation_id), PRIMARY KEY (chantier_id, prestation_id)) DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci ENGINE = InnoDB');
   $this->addSql('CREATE TABLE chantier_image (id INT AUTO_INCREMENT NOT NULL, nom_stocke VARCHAR(255) NOT NULL, alt VARCHAR(255) NOT NULL, legende VARCHAR(255) DEFAULT NULL, ordre INT NOT NULL, type VARCHAR(255) NOT NULL, groupe VARCHAR(255) DEFAULT NULL, chantier_id INT NOT NULL, INDEX IDX_D6FB73FFD0C0049D (chantier_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci ENGINE = InnoDB');
   $this->addSql('CREATE TABLE demande_devis (id INT AUTO_INCREMENT NOT NULL, type VARCHAR(255) NOT NULL, nom VARCHAR(255) NOT NULL, email VARCHAR(255) NOT NULL, telephone VARCHAR(255) NOT NULL, ville VARCHAR(255) NOT NULL, adresse VARCHAR(255) DEFAULT NULL, message LONGTEXT DEFAULT NULL, description LONGTEXT DEFAULT NULL, consentement_rgpd TINYINT NOT NULL, statut VARCHAR(255) NOT NULL, created_at DATETIME NOT NULL, PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci ENGINE = InnoDB');
   $this->addSql('CREATE TABLE demande_devis_prestation (demande_devis_id INT NOT NULL, prestation_id INT NOT NULL, INDEX IDX_F44B4073787B318 (demande_devis_id), INDEX IDX_F44B40739E45C554 (prestation_id), PRIMARY KEY (demande_devis_id, prestation_id)) DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci ENGINE = InnoDB');
   $this->addSql('CREATE TABLE piece_jointe (id INT AUTO_INCREMENT NOT NULL, nom_original VARCHAR(255) NOT NULL, nom_stocke VARCHAR(255) NOT NULL, mime VARCHAR(255) NOT NULL, taille INT NOT NULL, demande_id INT NOT NULL, INDEX IDX_AB5111D480E95E18 (demande_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci ENGINE = InnoDB');
   $this->addSql('CREATE TABLE prestation (id INT AUTO_INCREMENT NOT NULL, slug VARCHAR(255) NOT NULL, titre VARCHAR(255) NOT NULL, description LONGTEXT NOT NULL, icone VARCHAR(255) DEFAULT NULL, ordre INT NOT NULL, publie TINYINT NOT NULL, UNIQUE INDEX UNIQ_51C88FAD989D9B62 (slug), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci ENGINE = InnoDB');
   $this->addSql('CREATE TABLE temoignage (id INT AUTO_INCREMENT NOT NULL, auteur VARCHAR(255) NOT NULL, fonction VARCHAR(255) DEFAULT NULL, contenu LONGTEXT NOT NULL, note INT DEFAULT NULL, publie TINYINT NOT NULL, PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci ENGINE = InnoDB');
   $this->addSql('CREATE TABLE user (id INT AUTO_INCREMENT NOT NULL, email VARCHAR(255) NOT NULL, password VARCHAR(255) NOT NULL, roles JSON NOT NULL, UNIQUE INDEX UNIQ_8D93D649E7927C74 (email), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci ENGINE = InnoDB');
   $this->addSql('CREATE TABLE messenger_messages (id BIGINT AUTO_INCREMENT NOT NULL, body LONGTEXT NOT NULL, headers LONGTEXT NOT NULL, queue_name VARCHAR(190) NOT NULL, created_at DATETIME NOT NULL, available_at DATETIME NOT NULL, delivered_at DATETIME DEFAULT NULL, INDEX IDX_75EA56E0FB7336F0E3BD61CE16BA31DBBF396750 (queue_name, available_at, delivered_at, id), PRIMARY KEY (id))');
   $this->addSql('ALTER TABLE chantier ADD CONSTRAINT FK_636F27F63F0A9AF5 FOREIGN KEY (couverture_id) REFERENCES chantier_image (id) ON DELETE SET NULL');
   $this->addSql('ALTER TABLE chantier_prestation ADD CONSTRAINT FK_23CA237ED0C0049D FOREIGN KEY (chantier_id) REFERENCES chantier (id) ON DELETE CASCADE');
   $this->addSql('ALTER TABLE chantier_prestation ADD CONSTRAINT FK_23CA237E9E45C554 FOREIGN KEY (prestation_id) REFERENCES prestation (id) ON DELETE CASCADE');
   $this->addSql('ALTER TABLE chantier_image ADD CONSTRAINT FK_D6FB73FFD0C0049D FOREIGN KEY (chantier_id) REFERENCES chantier (id) ON DELETE CASCADE');
   $this->addSql('ALTER TABLE demande_devis_prestation ADD CONSTRAINT FK_F44B4073787B318 FOREIGN KEY (demande_devis_id) REFERENCES demande_devis (id) ON DELETE CASCADE');
   $this->addSql('ALTER TABLE demande_devis_prestation ADD CONSTRAINT FK_F44B40739E45C554 FOREIGN KEY (prestation_id) REFERENCES prestation (id) ON DELETE CASCADE');
   $this->addSql('ALTER TABLE piece_jointe ADD CONSTRAINT FK_AB5111D480E95E18 FOREIGN KEY (demande_id) REFERENCES demande_devis (id) ON DELETE CASCADE');
   return;
  }
  if ($platform instanceof \Doctrine\DBAL\Platforms\SQLitePlatform) {
   $this->addSql('CREATE TABLE chantier (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, slug VARCHAR(255) NOT NULL, titre VARCHAR(255) NOT NULL, ville VARCHAR(255) NOT NULL, annee INTEGER NOT NULL, description CLOB NOT NULL, travaux CLOB DEFAULT NULL, resistance_thermique VARCHAR(255) DEFAULT NULL, duree VARCHAR(255) DEFAULT NULL, points_singuliers CLOB DEFAULT NULL, resultats CLOB DEFAULT NULL, avant_creation BOOLEAN NOT NULL, publie BOOLEAN NOT NULL, created_at DATETIME NOT NULL, updated_at DATETIME NOT NULL, couverture_id INTEGER DEFAULT NULL, CONSTRAINT FK_636F27F63F0A9AF5 FOREIGN KEY (couverture_id) REFERENCES chantier_image (id) ON DELETE SET NULL NOT DEFERRABLE INITIALLY IMMEDIATE)');
   $this->addSql('CREATE UNIQUE INDEX UNIQ_636F27F6989D9B62 ON chantier (slug)');
   $this->addSql('CREATE INDEX IDX_636F27F63F0A9AF5 ON chantier (couverture_id)');
   $this->addSql('CREATE TABLE chantier_prestation (chantier_id INTEGER NOT NULL, prestation_id INTEGER NOT NULL, PRIMARY KEY (chantier_id, prestation_id), CONSTRAINT FK_23CA237ED0C0049D FOREIGN KEY (chantier_id) REFERENCES chantier (id) ON DELETE CASCADE NOT DEFERRABLE INITIALLY IMMEDIATE, CONSTRAINT FK_23CA237E9E45C554 FOREIGN KEY (prestation_id) REFERENCES prestation (id) ON DELETE CASCADE NOT DEFERRABLE INITIALLY IMMEDIATE)');
   $this->addSql('CREATE INDEX IDX_23CA237ED0C0049D ON chantier_prestation (chantier_id)');
   $this->addSql('CREATE INDEX IDX_23CA237E9E45C554 ON chantier_prestation (prestation_id)');
   $this->addSql('CREATE TABLE chantier_image (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, nom_stocke VARCHAR(255) NOT NULL, alt VARCHAR(255) NOT NULL, legende VARCHAR(255) DEFAULT NULL, ordre INTEGER NOT NULL, type VARCHAR(255) NOT NULL, groupe VARCHAR(255) DEFAULT NULL, chantier_id INTEGER NOT NULL, CONSTRAINT FK_D6FB73FFD0C0049D FOREIGN KEY (chantier_id) REFERENCES chantier (id) ON DELETE CASCADE NOT DEFERRABLE INITIALLY IMMEDIATE)');
   $this->addSql('CREATE INDEX IDX_D6FB73FFD0C0049D ON chantier_image (chantier_id)');
   $this->addSql('CREATE TABLE demande_devis (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, type VARCHAR(255) NOT NULL, nom VARCHAR(255) NOT NULL, email VARCHAR(255) NOT NULL, telephone VARCHAR(255) NOT NULL, ville VARCHAR(255) NOT NULL, adresse VARCHAR(255) DEFAULT NULL, message CLOB DEFAULT NULL, description CLOB DEFAULT NULL, consentement_rgpd BOOLEAN NOT NULL, statut VARCHAR(255) NOT NULL, created_at DATETIME NOT NULL)');
   $this->addSql('CREATE TABLE demande_devis_prestation (demande_devis_id INTEGER NOT NULL, prestation_id INTEGER NOT NULL, PRIMARY KEY (demande_devis_id, prestation_id), CONSTRAINT FK_F44B4073787B318 FOREIGN KEY (demande_devis_id) REFERENCES demande_devis (id) ON DELETE CASCADE NOT DEFERRABLE INITIALLY IMMEDIATE, CONSTRAINT FK_F44B40739E45C554 FOREIGN KEY (prestation_id) REFERENCES prestation (id) ON DELETE CASCADE NOT DEFERRABLE INITIALLY IMMEDIATE)');
   $this->addSql('CREATE INDEX IDX_F44B4073787B318 ON demande_devis_prestation (demande_devis_id)');
   $this->addSql('CREATE INDEX IDX_F44B40739E45C554 ON demande_devis_prestation (prestation_id)');
   $this->addSql('CREATE TABLE piece_jointe (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, nom_original VARCHAR(255) NOT NULL, nom_stocke VARCHAR(255) NOT NULL, mime VARCHAR(255) NOT NULL, taille INTEGER NOT NULL, demande_id INTEGER NOT NULL, CONSTRAINT FK_AB5111D480E95E18 FOREIGN KEY (demande_id) REFERENCES demande_devis (id) ON DELETE CASCADE NOT DEFERRABLE INITIALLY IMMEDIATE)');
   $this->addSql('CREATE INDEX IDX_AB5111D480E95E18 ON piece_jointe (demande_id)');
   $this->addSql('CREATE TABLE prestation (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, slug VARCHAR(255) NOT NULL, titre VARCHAR(255) NOT NULL, description CLOB NOT NULL, icone VARCHAR(255) DEFAULT NULL, ordre INTEGER NOT NULL, publie BOOLEAN NOT NULL)');
   $this->addSql('CREATE UNIQUE INDEX UNIQ_51C88FAD989D9B62 ON prestation (slug)');
   $this->addSql('CREATE TABLE temoignage (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, auteur VARCHAR(255) NOT NULL, fonction VARCHAR(255) DEFAULT NULL, contenu CLOB NOT NULL, note INTEGER DEFAULT NULL, publie BOOLEAN NOT NULL)');
   $this->addSql('CREATE TABLE user (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, email VARCHAR(255) NOT NULL, password VARCHAR(255) NOT NULL, roles CLOB NOT NULL)');
   $this->addSql('CREATE UNIQUE INDEX UNIQ_8D93D649E7927C74 ON user (email)');
   $this->addSql('CREATE TABLE messenger_messages (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, body CLOB NOT NULL, headers CLOB NOT NULL, queue_name VARCHAR(190) NOT NULL, created_at DATETIME NOT NULL, available_at DATETIME NOT NULL, delivered_at DATETIME DEFAULT NULL)');
   $this->addSql('CREATE INDEX IDX_75EA56E0FB7336F0E3BD61CE16BA31DBBF396750 ON messenger_messages (queue_name, available_at, delivered_at, id)');
   return;
  }
  $this->abortIf(true, 'Only MySQL/MariaDB and SQLite are supported.');
 }
 public function down(Schema $schema): void {
  $this->throwIrreversibleMigrationException('Initial schema contains business data. Restore a backup.');
 }
}
