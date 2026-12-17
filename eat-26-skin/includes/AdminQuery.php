<?php

declare(strict_types=1);

namespace Eat26Skin;

final class AdminQuery
{
    public const PAGE_SIZE = 20;

    public const SORTABLE = [
        'id',
        'ip_address',
        'sample_code',
        'test_date',
        'birthdate',
        'age',
        'sex',
        'height_inches',
        'low_weight',
        'ideal_weight',
        'current_weight',
        'high_weight',
        'BMI',
        'Score',
        'Result',
        'test_type',
        'results_id',
        'name',
        'organization',
        'email',
        'type',
        'city',
        'state',
        'address',
        'zipcode',
    ];

    /** @var Store */
    private $store;

    public function __construct(Store $store)
    {
        $this->store = $store;
    }

    public function listings(string $bucket, array $args): array
    {
        $orderBy = (string) ($args['order_by'] ?? 'id');
        if (!in_array($orderBy, self::SORTABLE, true)) {
            $orderBy = 'id';
        }
        $direction = strtoupper((string) ($args['direction'] ?? 'DESC')) === 'ASC' ? 'ASC' : 'DESC';
        $page = max(0, (int) ($args['page'] ?? 0));
        $offset = $page * self::PAGE_SIZE;
        $year = isset($args['year']) && $args['year'] !== '' ? (int) $args['year'] : null;

        if ($bucket === 'perm') {
            $rows = $this->store->permissions($orderBy, $direction, $offset, self::PAGE_SIZE + 1);
        } else {
            $testType = $bucket === 'eat40' ? 'eat40' : 'eat26';
            $rows = $this->store->listJoined($testType, $orderBy, $direction, $offset, self::PAGE_SIZE + 1, $year);
        }

        $hasNext = count($rows) > self::PAGE_SIZE;
        if ($hasNext) {
            array_pop($rows);
        }

        return [
            'rows' => $rows,
            'has_next' => $hasNext,
            'has_prev' => $page > 0,
        ];
    }

    public function csv(string $testType, ?int $year): string
    {
        $testType = $testType === 'eat40' ? 'eat40' : 'eat26';
        $rows = $this->store->listJoined($testType, 'test_date', 'DESC', 0, PHP_INT_MAX, $year);
        if ($rows === []) {
            return '';
        }

        $handle = fopen('php://temp', 'r+');
        fputcsv($handle, array_keys($rows[0]), ',', '"', '\\');
        foreach ($rows as $row) {
            fputcsv($handle, array_values($row), ',', '"', '\\');
        }
        rewind($handle);
        $csv = stream_get_contents($handle);
        fclose($handle);

        return $csv === false ? '' : $csv;
    }

    public function delete(string $bucket, int $id): bool
    {
        if ($id < 1) {
            return false;
        }
        if ($bucket === 'perm') {
            return $this->store->deletePermission($id);
        }
        $testType = $bucket === 'eat40' ? 'eat40' : 'eat26';

        return $this->store->deleteScreening($testType, $id);
    }
}
