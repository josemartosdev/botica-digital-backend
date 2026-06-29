<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20260629092112 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE medications (id INT AUTO_INCREMENT NOT NULL, name VARCHAR(150) NOT NULL, lab VARCHAR(120) NOT NULL, price VARCHAR(255) NOT NULL, stock INT NOT NULL, requires_prescription TINYINT NOT NULL, image_url VARCHAR(255) DEFAULT NULL, status VARCHAR(30) NOT NULL, is_deleted TINYINT NOT NULL, created_at DATETIME NOT NULL, updated_at DATETIME NOT NULL, pharmacy_id INT NOT NULL, INDEX IDX_4B51506C8A94ABE2 (pharmacy_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE pharmacy_profiles (id INT AUTO_INCREMENT NOT NULL, pharmacy_name VARCHAR(140) NOT NULL, manager_name VARCHAR(120) NOT NULL, user_id INT NOT NULL, UNIQUE INDEX UNIQ_6D76D437A76ED395 (user_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE reservations (id INT AUTO_INCREMENT NOT NULL, quantity INT NOT NULL, has_prescription TINYINT NOT NULL, status VARCHAR(30) NOT NULL, created_at DATETIME NOT NULL, updated_at DATETIME NOT NULL, client_id INT NOT NULL, pharmacy_id INT NOT NULL, medication_id INT NOT NULL, INDEX IDX_4DA23919EB6921 (client_id), INDEX IDX_4DA2398A94ABE2 (pharmacy_id), INDEX IDX_4DA2392C4DE6DA (medication_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE users (id INT AUTO_INCREMENT NOT NULL, email VARCHAR(180) NOT NULL, name VARCHAR(120) NOT NULL, phone VARCHAR(40) DEFAULT NULL, app_role VARCHAR(20) NOT NULL, roles JSON NOT NULL, password VARCHAR(255) NOT NULL, created_at DATETIME NOT NULL, UNIQUE INDEX uniq_user_email (email), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('ALTER TABLE medications ADD CONSTRAINT FK_4B51506C8A94ABE2 FOREIGN KEY (pharmacy_id) REFERENCES users (id)');
        $this->addSql('ALTER TABLE pharmacy_profiles ADD CONSTRAINT FK_6D76D437A76ED395 FOREIGN KEY (user_id) REFERENCES users (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE reservations ADD CONSTRAINT FK_4DA23919EB6921 FOREIGN KEY (client_id) REFERENCES users (id)');
        $this->addSql('ALTER TABLE reservations ADD CONSTRAINT FK_4DA2398A94ABE2 FOREIGN KEY (pharmacy_id) REFERENCES users (id)');
        $this->addSql('ALTER TABLE reservations ADD CONSTRAINT FK_4DA2392C4DE6DA FOREIGN KEY (medication_id) REFERENCES medications (id)');
        $this->addSql('ALTER TABLE medication DROP FOREIGN KEY `Medication_pharmacyId_fkey`');
        $this->addSql('ALTER TABLE pharmacyprofile DROP FOREIGN KEY `PharmacyProfile_userId_fkey`');
        $this->addSql('ALTER TABLE reservation DROP FOREIGN KEY `Reservation_clientId_fkey`');
        $this->addSql('ALTER TABLE reservation DROP FOREIGN KEY `Reservation_medicationId_fkey`');
        $this->addSql('ALTER TABLE reservation DROP FOREIGN KEY `Reservation_pharmacyId_fkey`');
        $this->addSql('DROP TABLE _prisma_migrations');
        $this->addSql('DROP TABLE medication');
        $this->addSql('DROP TABLE pharmacyprofile');
        $this->addSql('DROP TABLE reservation');
        $this->addSql('DROP TABLE user');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE _prisma_migrations (id VARCHAR(36) CHARACTER SET utf8mb4 NOT NULL COLLATE `utf8mb4_unicode_ci`, checksum VARCHAR(64) CHARACTER SET utf8mb4 NOT NULL COLLATE `utf8mb4_unicode_ci`, finished_at DATETIME DEFAULT NULL, migration_name VARCHAR(255) CHARACTER SET utf8mb4 NOT NULL COLLATE `utf8mb4_unicode_ci`, logs TEXT CHARACTER SET utf8mb4 DEFAULT NULL COLLATE `utf8mb4_unicode_ci`, rolled_back_at DATETIME DEFAULT NULL, started_at DATETIME DEFAULT \'CURRENT_TIMESTAMP(3)\' NOT NULL, applied_steps_count INT UNSIGNED DEFAULT 0 NOT NULL, PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB COMMENT = \'\' ');
        $this->addSql('CREATE TABLE medication (id INT AUTO_INCREMENT NOT NULL, pharmacyId INT NOT NULL, name VARCHAR(191) CHARACTER SET utf8mb4 NOT NULL COLLATE `utf8mb4_unicode_ci`, lab VARCHAR(191) CHARACTER SET utf8mb4 NOT NULL COLLATE `utf8mb4_unicode_ci`, price NUMERIC(10, 2) NOT NULL, stock INT NOT NULL, requiresPrescription TINYINT NOT NULL, imageUrl VARCHAR(191) CHARACTER SET utf8mb4 DEFAULT NULL COLLATE `utf8mb4_unicode_ci`, status ENUM(\'disponible\', \'pocas_unidades\', \'agotado\') CHARACTER SET utf8mb4 DEFAULT \'disponible\' NOT NULL COLLATE `utf8mb4_unicode_ci`, isDeleted TINYINT DEFAULT 0 NOT NULL, createdAt DATETIME DEFAULT \'CURRENT_TIMESTAMP(3)\' NOT NULL, updatedAt DATETIME NOT NULL, INDEX Medication_pharmacyId_idx (pharmacyId), INDEX Medication_name_idx (name), INDEX Medication_status_idx (status), INDEX Medication_isDeleted_idx (isDeleted), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB COMMENT = \'\' ');
        $this->addSql('CREATE TABLE pharmacyprofile (id INT AUTO_INCREMENT NOT NULL, userId INT NOT NULL, pharmacyName VARCHAR(191) CHARACTER SET utf8mb4 NOT NULL COLLATE `utf8mb4_unicode_ci`, managerName VARCHAR(191) CHARACTER SET utf8mb4 NOT NULL COLLATE `utf8mb4_unicode_ci`, UNIQUE INDEX PharmacyProfile_userId_key (userId), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB COMMENT = \'\' ');
        $this->addSql('CREATE TABLE reservation (id INT AUTO_INCREMENT NOT NULL, clientId INT NOT NULL, pharmacyId INT NOT NULL, medicationId INT NOT NULL, quantity INT NOT NULL, hasPrescription TINYINT NOT NULL, status ENUM(\'pendiente\', \'aceptada\', \'preparando\', \'lista_para_recoger\', \'recogida\', \'cancelada\', \'rechazada\', \'entregada\') CHARACTER SET utf8mb4 DEFAULT \'pendiente\' NOT NULL COLLATE `utf8mb4_unicode_ci`, createdAt DATETIME DEFAULT \'CURRENT_TIMESTAMP(3)\' NOT NULL, updatedAt DATETIME NOT NULL, INDEX Reservation_clientId_idx (clientId), INDEX Reservation_pharmacyId_idx (pharmacyId), INDEX Reservation_medicationId_idx (medicationId), INDEX Reservation_status_idx (status), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB COMMENT = \'\' ');
        $this->addSql('CREATE TABLE user (id INT AUTO_INCREMENT NOT NULL, role ENUM(\'cliente\', \'farmacia\') CHARACTER SET utf8mb4 NOT NULL COLLATE `utf8mb4_unicode_ci`, name VARCHAR(191) CHARACTER SET utf8mb4 NOT NULL COLLATE `utf8mb4_unicode_ci`, email VARCHAR(191) CHARACTER SET utf8mb4 NOT NULL COLLATE `utf8mb4_unicode_ci`, phone VARCHAR(191) CHARACTER SET utf8mb4 DEFAULT NULL COLLATE `utf8mb4_unicode_ci`, passwordHash VARCHAR(191) CHARACTER SET utf8mb4 NOT NULL COLLATE `utf8mb4_unicode_ci`, createdAt DATETIME DEFAULT \'CURRENT_TIMESTAMP(3)\' NOT NULL, UNIQUE INDEX User_email_key (email), INDEX User_role_idx (role), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB COMMENT = \'\' ');
        $this->addSql('ALTER TABLE medication ADD CONSTRAINT `Medication_pharmacyId_fkey` FOREIGN KEY (pharmacyId) REFERENCES user (id) ON UPDATE CASCADE');
        $this->addSql('ALTER TABLE pharmacyprofile ADD CONSTRAINT `PharmacyProfile_userId_fkey` FOREIGN KEY (userId) REFERENCES user (id) ON UPDATE CASCADE ON DELETE CASCADE');
        $this->addSql('ALTER TABLE reservation ADD CONSTRAINT `Reservation_clientId_fkey` FOREIGN KEY (clientId) REFERENCES user (id) ON UPDATE CASCADE');
        $this->addSql('ALTER TABLE reservation ADD CONSTRAINT `Reservation_medicationId_fkey` FOREIGN KEY (medicationId) REFERENCES medication (id) ON UPDATE CASCADE');
        $this->addSql('ALTER TABLE reservation ADD CONSTRAINT `Reservation_pharmacyId_fkey` FOREIGN KEY (pharmacyId) REFERENCES user (id) ON UPDATE CASCADE');
        $this->addSql('ALTER TABLE medications DROP FOREIGN KEY FK_4B51506C8A94ABE2');
        $this->addSql('ALTER TABLE pharmacy_profiles DROP FOREIGN KEY FK_6D76D437A76ED395');
        $this->addSql('ALTER TABLE reservations DROP FOREIGN KEY FK_4DA23919EB6921');
        $this->addSql('ALTER TABLE reservations DROP FOREIGN KEY FK_4DA2398A94ABE2');
        $this->addSql('ALTER TABLE reservations DROP FOREIGN KEY FK_4DA2392C4DE6DA');
        $this->addSql('DROP TABLE medications');
        $this->addSql('DROP TABLE pharmacy_profiles');
        $this->addSql('DROP TABLE reservations');
        $this->addSql('DROP TABLE users');
    }
}
