<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20230414090800 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('ALTER TABLE invoice ADD COLUMN created_at DATETIME NOT NULL');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('CREATE TEMPORARY TABLE __temp__invoice AS SELECT id, type, customer_id, number, nett_amount, gross_amount, tax_amount, currency FROM invoice');
        $this->addSql('DROP TABLE invoice');
        $this->addSql('CREATE TABLE invoice (id CHAR(36) NOT NULL, type VARCHAR(255) NOT NULL, customer_id CHAR(36) NOT NULL, number VARCHAR(255) NOT NULL, nett_amount VARCHAR(255) NOT NULL, gross_amount VARCHAR(255) NOT NULL, tax_amount VARCHAR(255) NOT NULL, currency VARCHAR(3) NOT NULL, PRIMARY KEY(id))');
        $this->addSql('INSERT INTO invoice (id, type, customer_id, number, nett_amount, gross_amount, tax_amount, currency) SELECT id, type, customer_id, number, nett_amount, gross_amount, tax_amount, currency FROM __temp__invoice');
        $this->addSql('DROP TABLE __temp__invoice');
    }
}
