<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20261126213007 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE consulta (id INT AUTO_INCREMENT NOT NULL, nombre VARCHAR(150) NOT NULL, email VARCHAR(180) NOT NULL, telefono VARCHAR(50) DEFAULT NULL, mensaje LONGTEXT NOT NULL, fecha DATETIME NOT NULL, obra_id INT DEFAULT NULL, INDEX IDX_A6FE3FDE3C2672C8 (obra_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE obra (id INT AUTO_INCREMENT NOT NULL, titulo VARCHAR(255) NOT NULL, descripcion LONGTEXT DEFAULT NULL, tecnica VARCHAR(100) NOT NULL, dimensiones VARCHAR(100) DEFAULT NULL, anio INT DEFAULT NULL, precio NUMERIC(10, 2) DEFAULT NULL, imagen VARCHAR(255) DEFAULT NULL, estado VARCHAR(50) NOT NULL, destacada TINYINT NOT NULL, PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('ALTER TABLE consulta ADD CONSTRAINT FK_A6FE3FDE3C2672C8 FOREIGN KEY (obra_id) REFERENCES obra (id) ON DELETE SET NULL');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE consulta DROP FOREIGN KEY FK_A6FE3FDE3C2672C8');
        $this->addSql('DROP TABLE consulta');
        $this->addSql('DROP TABLE obra');
    }
}
