<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20261223143810 extends AbstractMigration
{
    public function getDescription() : string
    {
        return 'Add new field "groupowner"';
    }

    public function up(Schema $schema) : void
    {
        $this->addSql('ALTER TABLE short_urls ADD COLUMN groupowner VARCHAR(255) NULL AFTER owner');
    }

    public function down(Schema $schema) : void
    {
        $this->addSql('ALTER TABLE short_urls DROP COLUMN groupowner');
    }
}
