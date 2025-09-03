<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20230413072000 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('CREATE TABLE invoice (id CHAR(36) NOT NULL, type VARCHAR(255) NOT NULL, customer_id CHAR(36) NOT NULL, number VARCHAR(255) NOT NULL, nett_amount VARCHAR(255) NOT NULL, gross_amount VARCHAR(255) NOT NULL, tax_amount VARCHAR(255) NOT NULL, currency VARCHAR(3) NOT NULL, PRIMARY KEY(id))');
        $this->addSql('CREATE TABLE payment (id CHAR(36) NOT NULL, customer_id CHAR(36) NOT NULL, amount VARCHAR(255) NOT NULL, currency VARCHAR(3) NOT NULL, PRIMARY KEY(id))');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('DROP TABLE invoice');
        $this->addSql('DROP TABLE payment');
    }
}
