<?php

declare(strict_types=1);

namespace App\Data\Migration;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20261215020509 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE products ADD status VARCHAR DEFAULT NULL');

        $this->addSql("UPDATE products SET status = 'active' WHERE status IS NULL");

        $this->addSql('ALTER TABLE products ALTER COLUMN status SET NOT NULL');

        $this->addSql('ALTER TABLE products DROP currency');
        $this->addSql('ALTER TABLE products ALTER amount TYPE VARCHAR');
        $this->addSql('ALTER TABLE products ALTER amount DROP NOT NULL');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_B3BA5A5A20FA7C9D ON products (cipher)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('DROP INDEX UNIQ_B3BA5A5A20FA7C9D');
        $this->addSql('ALTER TABLE products ADD currency VARCHAR(3) NOT NULL');
        $this->addSql('ALTER TABLE products DROP status');
        $this->addSql('ALTER TABLE products ALTER amount TYPE VARCHAR(16)');
        $this->addSql('ALTER TABLE products ALTER amount SET NOT NULL');
    }
}
