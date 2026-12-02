<?php

declare(strict_types=1);

namespace Eat26Skin;

final class Schema
{
    public const TABLES = [
        'eat_eat26_result',
        'eat_eat40_result',
        'eat_permission',
        'eat_test_results',
    ];

    public static function ensure(Store $store): void
    {
        foreach (self::TABLES as $table) {
            if (!$store->tableExists($table)) {
                $store->createTable($table);
            }
        }
    }

    public static function createStatements(): array
    {
        return [
            'eat_eat26_result' => self::eat26ItemsSql(),
            'eat_eat40_result' => self::eat40ItemsSql(),
            'eat_permission' => self::permissionSql(),
            'eat_test_results' => self::summarySql(),
        ];
    }

    private static function eat26ItemsSql(): string
    {
        $cols = self::itemColumns(26);

        return "CREATE TABLE `eat_eat26_result` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
{$cols}
  PRIMARY KEY (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8;";
    }

    private static function eat40ItemsSql(): string
    {
        $cols = self::itemColumns(40);

        return "CREATE TABLE `eat_eat40_result` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
{$cols}
  PRIMARY KEY (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8;";
    }

    private static function itemColumns(int $length): string
    {
        $lines = [];
        for ($i = 1; $i <= $length; $i++) {
            $lines[] = "  `q{$i}` tinyint(4) NOT NULL,";
        }
        foreach (['qa', 'qb', 'qc', 'qd', 'qe', 'qf'] as $col) {
            $lines[] = "  `{$col}` tinyint(4) NOT NULL,";
        }

        return implode("\n", $lines);
    }

    private static function permissionSql(): string
    {
        return "CREATE TABLE `eat_permission` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `type` varchar(32) NOT NULL,
  `salutation` varchar(128) NOT NULL,
  `name` varchar(128) NOT NULL,
  `organization` varchar(128) NOT NULL,
  `position` varchar(128) NOT NULL,
  `address` varchar(128) NOT NULL,
  `city` varchar(128) NOT NULL,
  `state` varchar(128) NOT NULL,
  `zipcode` varchar(32) NOT NULL,
  `phone` varchar(32) NOT NULL,
  `email` varchar(128) NOT NULL,
  `reference` varchar(128) NOT NULL,
  `comments` varchar(1024) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8;";
    }

    private static function summarySql(): string
    {
        return "CREATE TABLE `eat_test_results` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `ip_address` varchar(16) DEFAULT NULL,
  `sample_code` varchar(7) NOT NULL,
  `test_date` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `birthdate` date NOT NULL,
  `age` int(11) NOT NULL,
  `sex` varchar(6) NOT NULL COMMENT 'male/female',
  `height_inches` smallint(6) NOT NULL,
  `low_weight` smallint(6) NOT NULL,
  `ideal_weight` smallint(6) NOT NULL,
  `current_weight` smallint(6) NOT NULL,
  `high_weight` smallint(6) NOT NULL,
  `BMI` tinyint(4) NOT NULL,
  `Score` tinyint(4) NOT NULL,
  `Result` varchar(4) NOT NULL COMMENT 'pass/fail',
  `test_type` varchar(12) NOT NULL,
  `results_id` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8;";
    }
}
