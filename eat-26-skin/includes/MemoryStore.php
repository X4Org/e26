<?php

declare(strict_types=1);

namespace Eat26Skin;

final class MemoryStore implements Store
{
    /** @var array<string, true> */
    private $tables = [];

    /** @var list<string> */
    private $created = [];

    /** @var list<string> */
    private $dropped = [];

    /** @var array<string, list<array<string, mixed>>> */
    private $items = ['eat26' => [], 'eat40' => []];

    /** @var list<array<string, mixed>> */
    private $summaries = [];

    /** @var list<array<string, mixed>> */
    private $permissions = [];

    /** @var int */
    private $nextItemId = 1;

    /** @var int */
    private $nextSummaryId = 1;

    /** @var int */
    private $nextPermissionId = 1;

    public function tableExists(string $name): bool
    {
        return isset($this->tables[$name]);
    }

    public function createTable(string $name): void
    {
        if (isset($this->tables[$name])) {
            return;
        }
        $this->tables[$name] = true;
        $this->created[] = $name;
    }

    public function dropTable(string $name): void
    {
        unset($this->tables[$name]);
        $this->dropped[] = $name;
    }

    public function createdTables(): array
    {
        return $this->created;
    }

    public function droppedTables(): array
    {
        return $this->dropped;
    }

    public function insertItemAnswers(string $testType, array $row): int
    {
        $id = $this->nextItemId++;
        $row['id'] = $id;
        $this->items[$testType][] = $row;

        return $id;
    }

    public function insertSummary(array $row): int
    {
        $id = $this->nextSummaryId++;
        $row['id'] = $id;
        $this->summaries[] = $row;

        return $id;
    }

    public function itemAnswers(string $testType): array
    {
        return $this->items[$testType] ?? [];
    }

    public function summaries(): array
    {
        return $this->summaries;
    }

    public function listJoined(string $testType, string $orderBy, string $direction, int $offset, int $limit, ?int $year): array
    {
        $itemTable = $testType === 'eat40' ? 'eat40' : 'eat26';
        $itemsById = [];
        foreach ($this->items[$itemTable] as $item) {
            $itemsById[$item['id']] = $item;
        }

        $rows = [];
        foreach ($this->summaries as $summary) {
            if (($summary['test_type'] ?? '') !== $testType) {
                continue;
            }
            if ($year !== null) {
                $testDate = (string) ($summary['test_date'] ?? '');
                if (strpos($testDate, (string) $year) !== 0) {
                    continue;
                }
            }
            $item = $itemsById[$summary['results_id']] ?? [];
            $rows[] = array_merge($summary, $this->itemFields($item, $testType));
        }

        usort($rows, static function (array $a, array $b) use ($orderBy, $direction): int {
            $left = [$a[$orderBy] ?? null, $a['id'] ?? null];
            $right = [$b[$orderBy] ?? null, $b['id'] ?? null];
            if ($left == $right) {
                return 0;
            }
            $cmp = $left < $right ? -1 : 1;

            return $direction === 'ASC' ? $cmp : -$cmp;
        });

        return array_slice($rows, $offset, $limit);
    }

    public function insertPermission(array $row): int
    {
        $id = $this->nextPermissionId++;
        $row['id'] = $id;
        $this->permissions[] = $row;

        return $id;
    }

    public function permissions(string $orderBy, string $direction, int $offset, int $limit): array
    {
        $rows = $this->permissions;
        usort($rows, static function (array $a, array $b) use ($orderBy, $direction): int {
            $left = $a[$orderBy] ?? null;
            $right = $b[$orderBy] ?? null;
            if ($left == $right) {
                return 0;
            }
            $cmp = $left < $right ? -1 : 1;

            return $direction === 'ASC' ? $cmp : -$cmp;
        });

        return array_slice($rows, $offset, $limit);
    }

    public function deleteScreening(string $testType, int $summaryId): bool
    {
        $testType = $testType === 'eat40' ? 'eat40' : 'eat26';
        $resultsId = null;
        $kept = [];
        foreach ($this->summaries as $summary) {
            if ((int) $summary['id'] === $summaryId && ($summary['test_type'] ?? '') === $testType) {
                $resultsId = (int) $summary['results_id'];
                continue;
            }
            $kept[] = $summary;
        }
        if ($resultsId === null) {
            return false;
        }
        $this->summaries = $kept;
        $items = [];
        foreach ($this->items[$testType] as $item) {
            if ((int) $item['id'] !== $resultsId) {
                $items[] = $item;
            }
        }
        $this->items[$testType] = $items;

        return true;
    }

    public function deletePermission(int $id): bool
    {
        $kept = [];
        $found = false;
        foreach ($this->permissions as $row) {
            if ((int) $row['id'] === $id) {
                $found = true;
                continue;
            }
            $kept[] = $row;
        }
        if (!$found) {
            return false;
        }
        $this->permissions = $kept;

        return true;
    }

    private function itemFields(array $item, string $testType): array
    {
        $length = $testType === 'eat40' ? 40 : 26;
        $fields = [];
        for ($i = 1; $i <= $length; $i++) {
            $fields['q' . $i] = $item['q' . $i] ?? null;
        }
        foreach (['qa', 'qb', 'qc', 'qd', 'qe', 'qf'] as $key) {
            $fields[$key] = $item[$key] ?? null;
        }

        return $fields;
    }
}
