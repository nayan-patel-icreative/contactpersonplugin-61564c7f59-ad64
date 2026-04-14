<?php declare(strict_types=1);

namespace ICTECHContactPerson\Migration;

use Doctrine\DBAL\Connection;
use Shopware\Core\Framework\Migration\MigrationStep;

class Migration1713100000CreateContactPersonTables extends MigrationStep
{
    public function getCreationTimestamp(): int
    {
        return 1713100000;
    }

    public function update(Connection $connection): void
    {
        $connection->executeStatement(
            'CREATE TABLE IF NOT EXISTS ictech_contact_group (
'
            . 'id BINARY(16) NOT NULL,
'
            . 'name VARCHAR(255) NOT NULL,
'
            . 'technical_name VARCHAR(255) NULL,
'
            . 'created_at DATETIME(3) NOT NULL,
'
            . 'updated_at DATETIME(3) NULL,
'
            . 'PRIMARY KEY (id)
'
            . ') ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;'
        );

        $connection->executeStatement(
            'CREATE TABLE IF NOT EXISTS ictech_contact_person (
'
            . 'id BINARY(16) NOT NULL,
'
            . 'group_id BINARY(16) NULL,
'
            . 'name VARCHAR(255) NOT NULL,
'
            . 'street VARCHAR(255) NULL,
'
            . 'postal_code VARCHAR(50) NULL,
'
            . 'country VARCHAR(255) NULL,
'
            . 'state VARCHAR(255) NULL,
'
            . 'city VARCHAR(255) NULL,
'
            . 'email VARCHAR(255) NULL,
'
            . 'phone VARCHAR(255) NULL,
'
            . 'fax VARCHAR(255) NULL,
'
            . 'skype VARCHAR(255) NULL,
'
            . 'media_id VARCHAR(255) NULL,
'
            . 'created_at DATETIME(3) NOT NULL,
'
            . 'updated_at DATETIME(3) NULL,
'
            . 'PRIMARY KEY (id),
'
            . 'CONSTRAINT fk_ictech_contact_person_group_id FOREIGN KEY (group_id)
'
            . '  REFERENCES ictech_contact_group (id) ON DELETE SET NULL ON UPDATE CASCADE,
'
            . 'INDEX idx_ictech_contact_person_group_id (group_id)
'
            . ') ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;'
        );
    }

    public function updateDestructive(Connection $connection): void
    {
    }
}
