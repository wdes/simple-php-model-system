<?php

declare(strict_types = 1);

namespace SimplePhpModelSystem\Tests;

use PDO;

abstract class DatabaseAbstractTestCase extends AbstractTestCase
{

    /**
     * @var TestDatabase
     */
    private $dbConnection = null;

    public function setUp(): void
    {
        $this->loadDatabase();
    }

    /**
     * assertWasQuery
     *
     * @param  string $queryToCheck
     * @param  array<int|string,mixed>|null $execToCheck
     * @throws \PHPUnit\Framework\AssertionFailedError
     */
    protected function assertWasQuery(string $queryToCheck, ?array $execToCheck = null): void
    {
        $queries      = TestDatabase::getQueries();
        $queriesFound = [];
        foreach ($queries as $query) {
            if ($query[0] === $queryToCheck) {
                $this->assertStringContainsString($queryToCheck, $query[0]);
                if ($execToCheck !== null) {
                    $this->assertSame($execToCheck, $query[1]);
                }
                return;
            }
            $queriesFound[] = $query[0];
        }

        $this->fail(
            sprintf(
                'Query "%s" not found, in a total of %d queries: %s',
                $queryToCheck,
                count($queries),
                implode(', ', $queriesFound)
            )
        );
    }

    protected function loadDatabase(): void
    {
        if ($this->dbConnection !== null) {
            return;
        }

        $configFile = __DIR__ . DIRECTORY_SEPARATOR . 'config.php';
        if (! file_exists($configFile)) {
            // Do not kill the whole run: static analysis builds (Scrutinizer)
            // have no database, and a local developer should see a clear hint.
            $this->markTestSkipped(
                sprintf(
                    'Missing config file, please copy %s/config.dist.php to %s',
                    __DIR__,
                    $configFile
                )
            );
        }
        /** @var array{currentDatabaseEnv: string, database: array<string, array{adapter: string, name: string, host: string, user: string, pass: string, port: int, charset: string}>} $config */
        $config             = require $configFile;
        $this->dbConnection = new TestDatabase($config);
        $this->dbConnection->connect();
        $tables = $this->dbConnection->query('SHOW TABLES;');
        if ($tables === null) {
            echo 'Unable to list tables' . PHP_EOL;
            exit(1);
        }
        $tablesList = $tables->fetchAll(PDO::FETCH_COLUMN);
        if ($tablesList === false) {
            echo 'Unable to fetch table list value' . PHP_EOL;
            exit(1);
        }
        if (in_array('users', $tablesList)) {
            $this->emptyQueries();
            return;
        }
        $createUsers = <<<SQL
            CREATE TABLE `users` (
                user_uuid VARCHAR(128),
                first_name VARCHAR(50),
                last_name VARCHAR(50),
                date_of_birth DATE
            ) CHARACTER SET 'utf8';
SQL;
// Do not indent or add a comment on the line, PHP 7.2 compat
        $this->dbConnection->query($createUsers);
        $this->emptyQueries();
    }

    protected function emptyQueries(): void
    {
        TestDatabase::emptyQueries();
    }

}
