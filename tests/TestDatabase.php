<?php

declare(strict_types = 1);

namespace SimplePhpModelSystem\Tests;

use PDOStatement;
use SimplePhpModelSystem\Database;

class TestDatabase extends Database
{
    /**
     * @phpstan-var array<int, array{0: string, 1: array<int|string,mixed>}>
     * @var array[]
     */
    private static $queries = [];

    /**
     * @phpstan-return array<int, array{0: string, 1: array<int|string,mixed>}>
     * @return array[]
     */
    public static function getQueries(): array
    {
        return self::$queries;
    }

    /**
     * @param array<int|string,mixed> $params
     */
    public static function setQuery(string $query, array $params): void
    {
        self::$queries[] = [
            $query,
            $params,
        ];
    }

    public static function emptyQueries(): void
    {
        self::$queries = [];
    }

    public function query(string $query, array $exe = []): ?PDOStatement
    {
        self::setQuery($query, $exe);
        return parent::query($query, $exe);
    }

}
