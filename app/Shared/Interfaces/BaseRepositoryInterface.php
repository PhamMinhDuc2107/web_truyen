<?php

namespace App\Shared\Interfaces;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

interface BaseRepositoryInterface
{
    public function getAll(array $columns = ['*'], array $relations = [], string $orderBy = 'id', string $sortBy = 'asc'): Collection;
    public function find(int|string $id, array $relations = []): ?Model;
    public function findOrFail(int|string $id, array $relations = []): Model;
    public function findBy(string $column, mixed $value, array $relations = []): ?Model;
    public function findWhere(array $conditions, array $columns = ['*'], array $relations = []): Collection;


    public function firstWhere(array $conditions, array $relations = []): ?Model;

    public function create(array $attributes): Model;
    public function update(int|string $id, array $attributes): Model|bool;
    public function updateOrCreate(array $attributes, array $values = []): Model;
    public function delete(int|string $id): bool;
    public function deleteWhere(array $conditions): int;


    public function insert(array $data): bool;


    public function count(array $conditions = []): int;


    public function exists(array $conditions = []): bool;

    public function pluck(string $column, string $key = null, array $conditions = []): \Illuminate\Support\Collection;

    public function paginate(int $limit = 15, array $columns = ['*'], array $relations = [], array $conditions = [], string $orderBy = 'created_at', string $sortBy = 'desc'): LengthAwarePaginator;

    public function restore(int|string $id): bool;

    public function forceDelete(int|string $id): bool;
}
