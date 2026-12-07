<?php

declare(strict_types = 1);

namespace SimplePhpModelSystem\Test\Models;

use SimplePhpModelSystem\Database;
use SimplePhpModelSystem\Tests\DatabaseAbstractTestCase;

class DatabaseTest extends DatabaseAbstractTestCase
{

    public function testGetDbName(): void
    {
        $this->assertNotEmpty(Database::getInstance()->getDbName());
    }

    public function testMultipleConnections(): void
    {
        $main = Database::getInstance();

        $second = new Database(null, Database::SECOND_CONNECTION);
        $third  = new Database(null, Database::THIRD_CONNECTION);

        $this->assertSame($main, Database::getInstance(Database::MAIN_CONNECTION));
        $this->assertSame($second, Database::getInstance(Database::SECOND_CONNECTION));
        $this->assertSame($third, Database::getInstance(Database::THIRD_CONNECTION));
    }

}
