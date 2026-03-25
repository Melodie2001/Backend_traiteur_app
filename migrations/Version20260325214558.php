<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20260325214558 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE menu ADD CONSTRAINT FK_7D053A937A669A14 FOREIGN KEY (traiteur_id) REFERENCES `user` (id)');
        $this->addSql('ALTER TABLE quote_request ADD number_of_persons INT NOT NULL, ADD total_price DOUBLE PRECISION NOT NULL');
        $this->addSql('ALTER TABLE quote_request ADD CONSTRAINT FK_D478271B19EB6921 FOREIGN KEY (client_id) REFERENCES `user` (id)');
        $this->addSql('ALTER TABLE quote_request ADD CONSTRAINT FK_D478271B7A669A14 FOREIGN KEY (traiteur_id) REFERENCES `user` (id)');
        $this->addSql('ALTER TABLE quote_request ADD CONSTRAINT FK_D478271BCCD7E912 FOREIGN KEY (menu_id) REFERENCES menu (id)');
        $this->addSql('ALTER TABLE review ADD CONSTRAINT FK_794381C619EB6921 FOREIGN KEY (client_id) REFERENCES `user` (id)');
        $this->addSql('ALTER TABLE review ADD CONSTRAINT FK_794381C67A669A14 FOREIGN KEY (traiteur_id) REFERENCES `user` (id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE menu DROP FOREIGN KEY FK_7D053A937A669A14');
        $this->addSql('ALTER TABLE quote_request DROP FOREIGN KEY FK_D478271B19EB6921');
        $this->addSql('ALTER TABLE quote_request DROP FOREIGN KEY FK_D478271B7A669A14');
        $this->addSql('ALTER TABLE quote_request DROP FOREIGN KEY FK_D478271BCCD7E912');
        $this->addSql('ALTER TABLE quote_request DROP number_of_persons, DROP total_price');
        $this->addSql('ALTER TABLE review DROP FOREIGN KEY FK_794381C619EB6921');
        $this->addSql('ALTER TABLE review DROP FOREIGN KEY FK_794381C67A669A14');
    }
}

