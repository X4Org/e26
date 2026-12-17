<?php

declare(strict_types=1);

namespace Eat26Skin;

final class WpdbStore implements Store
{
    /** @var object */
    private $wpdb;

    public function __construct(object $wpdb)
    {
        $this->wpdb = $wpdb;
    }

    public function tableExists(string $name): bool
    {
        $found = $this->wpdb->get_var($this->wpdb->prepare('SHOW TABLES LIKE %s', $name));

        return $found === $name;
    }

    public function createTable(string $name): void
    {
        $sql = Schema::createStatements()[$name] ?? null;
        if ($sql === null) {
            return;
        }
        if (defined('ABSPATH')) {
            require_once ABSPATH . 'wp-admin/includes/upgrade.php';
        }
        if (function_exists('dbDelta')) {
            dbDelta($sql);
        } else {
            $this->wpdb->query($sql);
        }
    }

    public function insertItemAnswers(string $testType, array $row): int
    {
        $table = $testType === 'eat40' ? 'eat_eat40_result' : 'eat_eat26_result';
        $this->wpdb->insert($table, $row);
        return (int) $this->wpdb->insert_id;
    }

    public function insertSummary(array $row): int
    {
        $this->wpdb->insert('eat_test_results', $row);
        return (int) $this->wpdb->insert_id;
    }

    public function itemAnswers(string $testType): array
    {
        $table = $testType === 'eat40' ? 'eat_eat40_result' : 'eat_eat26_result';
        return $this->rows("SELECT * FROM {$table} ORDER BY id ASC");
    }

    public function summaries(): array
    {
        return $this->rows('SELECT * FROM eat_test_results ORDER BY id ASC');
    }

    public function listJoined(string $testType, string $orderBy, string $direction, int $offset, int $limit, ?int $year): array
    {
        $testType = $testType === 'eat40' ? 'eat40' : 'eat26';
        $itemTable = $testType === 'eat40' ? 'eat_eat40_result' : 'eat_eat26_result';
        $orderBy = in_array($orderBy, AdminQuery::SORTABLE, true) ? $orderBy : 'id';
        $direction = $direction === 'ASC' ? 'ASC' : 'DESC';
        $length = $testType === 'eat40' ? 40 : 26;

        $itemCols = [];
        for ($i = 1; $i <= $length; $i++) {
            $itemCols[] = "i.q{$i}";
        }
        $itemCols = array_merge($itemCols, ['i.qa', 'i.qb', 'i.qc', 'i.qd', 'i.qe', 'i.qf']);

        $sql = 'SELECT t.*, ' . implode(', ', $itemCols)
            . " FROM eat_test_results t INNER JOIN {$itemTable} i ON t.results_id = i.id"
            . ' WHERE t.test_type = %s';
        $params = [$testType];
        if ($year !== null) {
            $sql .= ' AND YEAR(t.test_date) = %d';
            $params[] = $year;
        }
        $sql .= " ORDER BY t.{$orderBy} {$direction}";
        if ($orderBy !== 'id') {
            $sql .= ", t.id {$direction}";
        }
        $sql .= ' LIMIT %d OFFSET %d';
        $params[] = $limit;
        $params[] = $offset;

        return $this->rows($this->wpdb->prepare($sql, $params));
    }

    public function insertPermission(array $row): int
    {
        $this->wpdb->insert('eat_permission', $row);
        return (int) $this->wpdb->insert_id;
    }

    public function permissions(string $orderBy, string $direction, int $offset, int $limit): array
    {
        $orderBy = in_array($orderBy, AdminQuery::SORTABLE, true) ? $orderBy : 'id';
        $direction = $direction === 'ASC' ? 'ASC' : 'DESC';
        $sql = $this->wpdb->prepare(
            "SELECT * FROM eat_permission ORDER BY {$orderBy} {$direction} LIMIT %d OFFSET %d",
            $limit,
            $offset
        );

        return $this->rows($sql);
    }

    public function deleteScreening(string $testType, int $summaryId): bool
    {
        $testType = $testType === 'eat40' ? 'eat40' : 'eat26';
        $itemTable = $testType === 'eat40' ? 'eat_eat40_result' : 'eat_eat26_result';
        $row = $this->wpdb->get_row(
            $this->wpdb->prepare(
                'SELECT id, results_id FROM eat_test_results WHERE id = %d AND test_type = %s',
                $summaryId,
                $testType
            ),
            ARRAY_A
        );
        if (!is_array($row)) {
            return false;
        }
        $this->wpdb->delete($itemTable, ['id' => (int) $row['results_id']]);
        $this->wpdb->delete('eat_test_results', ['id' => $summaryId]);

        return true;
    }

    public function deletePermission(int $id): bool
    {
        $deleted = $this->wpdb->delete('eat_permission', ['id' => $id]);

        return is_int($deleted) && $deleted > 0;
    }

    private function rows(string $sql): array
    {
        $results = $this->wpdb->get_results($sql, ARRAY_A);
        if (!is_array($results)) {
            return [];
        }
        $rows = [];
        foreach ($results as $row) {
            $rows[] = $this->castRow($row);
        }

        return $rows;
    }

    private function castRow(array $row): array
    {
        foreach (['id', 'age', 'height_inches', 'low_weight', 'ideal_weight', 'current_weight', 'high_weight', 'Score', 'results_id'] as $intKey) {
            if (isset($row[$intKey])) {
                $row[$intKey] = (int) $row[$intKey];
            }
        }
        if (isset($row['BMI'])) {
            $row['BMI'] = is_numeric($row['BMI']) ? (float) $row['BMI'] : $row['BMI'];
        }
        for ($i = 1; $i <= 40; $i++) {
            $key = 'q' . $i;
            if (isset($row[$key])) {
                $row[$key] = (int) $row[$key];
            }
        }
        foreach (['qa', 'qb', 'qc', 'qd', 'qe', 'qf'] as $key) {
            if (isset($row[$key])) {
                $row[$key] = (int) $row[$key];
            }
        }

        return $row;
    }
}
