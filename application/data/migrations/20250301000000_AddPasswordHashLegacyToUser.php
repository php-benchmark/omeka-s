<?php
namespace Omeka\Db\Migrations;

use Doctrine\DBAL\Connection;
use Omeka\Db\Migration\MigrationInterface;

class AddPasswordHashLegacyToUser implements MigrationInterface
{
    public function up(Connection $conn)
    {
        $conn->exec('ALTER TABLE user ADD password_hash_legacy VARCHAR(40) DEFAULT NULL;');
    }
}
