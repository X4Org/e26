<?php

declare(strict_types=1);

namespace Eat26Skin;

interface Store
{
    public function tableExists(string $name): bool;

    public function createTable(string $name): void;

    public function insertItemAnswers(string $testType, array $row): int;

    public function insertSummary(array $row): int;

    public function itemAnswers(string $testType): array;

    public function summaries(): array;

    public function listJoined(string $testType, string $orderBy, string $direction, int $offset, int $limit, ?int $year): array;

    public function insertPermission(array $row): int;

    public function permissions(string $orderBy, string $direction, int $offset, int $limit): array;

    public function deleteScreening(string $testType, int $summaryId): bool;

    public function deletePermission(int $id): bool;
}
