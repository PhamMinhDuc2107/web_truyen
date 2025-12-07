<?php

namespace App\Shared\Repositories;

use App\Shared\Interfaces\BaseRepositoryInterface;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Container\Container;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;

abstract class BaseRepository implements BaseRepositoryInterface
{
    /**
     * @var Model
     */
    protected $model;

    public function __construct()
    {
        $this->setModel();
    }

    abstract public function getModel();

    public function setModel()
    {
        $modelClass = $this->getModel();
        $this->model = Container::getInstance()->make($modelClass);
    }

    protected function newQuery(): Builder
    {
        return $this->model->newQuery();
    }

    protected function applyConditions(Builder $query, array $conditions): Builder
    {
        foreach ($conditions as $field => $value) {
            if (is_array($value) && count($value) === 3) {
                // Dạng ['views', '>', 1000]
                $query->where($value[0], $value[1], $value[2]);
            } elseif (is_array($value) && strtolower($field) === 'in') {
                // 4. Bổ sung logic cho whereIn (Code cũ bạn để continue là nó bỏ qua luôn)
                // Cách dùng: ['in' => ['status', ['published', 'draft']]]
                if (count($value) === 2) {
                    $query->whereIn($value[0], $value[1]);
                }
            } else {
                // Dạng ['status' => 'active']
                $query->where($field, $value);
            }
        }
        return $query;
    }

    /* --- READ --- */

    public function getAll(array $columns = ['*'], array $relations = [], string $orderBy = 'id', string $sortBy = 'asc'): Collection
    {
        return $this->newQuery()->with($relations)->orderBy($orderBy, $sortBy)->get($columns);
    }

    public function find(int|string $id, array $relations = []): ?Model
    {
        return $this->newQuery()->with($relations)->find($id);
    }

    public function findOrFail(int|string $id, array $relations = []): Model
    {
        return $this->newQuery()->with($relations)->findOrFail($id);
    }

    public function findBy(string $column, mixed $value, array $relations = []): ?Model
    {
        return $this->newQuery()->with($relations)->where($column, $value)->first();
    }

    public function findWhere(array $conditions, array $columns = ['*'], array $relations = []): Collection
    {
        $query = $this->newQuery()->with($relations);
        $this->applyConditions($query, $conditions);
        return $query->get($columns);
    }

    public function firstWhere(array $conditions, array $relations = []): ?Model
    {
        $query = $this->newQuery()->with($relations);
        $this->applyConditions($query, $conditions);
        return $query->first();
    }

    /* --- WRITE --- */

    public function create(array $attributes): Model
    {
        return $this->newQuery()->create($attributes);
    }

    public function update(int|string $id, array $attributes): Model|bool
    {
        $record = $this->find($id);
        if ($record) {
            $record->update($attributes);
            return $record;
        }
        return false;
    }

    public function updateOrCreate(array $attributes, array $values = []): Model
    {
        return $this->newQuery()->updateOrCreate($attributes, $values);
    }

    public function insert(array $data): bool
    {
        return $this->newQuery()->insert($data);
    }

    public function delete(int|string $id): bool
    {
        $record = $this->find($id);
        if ($record) {
            return $record->delete();
        }
        return false;
    }

    public function deleteWhere(array $conditions): int
    {
        $query = $this->newQuery();
        $this->applyConditions($query, $conditions);
        return $query->delete();
    }

    /* --- STATS & UTILS --- */

    public function count(array $conditions = []): int
    {
        $query = $this->newQuery();
        $this->applyConditions($query, $conditions);
        return $query->count();
    }

    public function exists(array $conditions = []): bool
    {
        $query = $this->newQuery();
        $this->applyConditions($query, $conditions);
        return $query->exists();
    }

    public function pluck(string $column, string $key = null, array $conditions = []): \Illuminate\Support\Collection
    {
        $query = $this->newQuery();
        $this->applyConditions($query, $conditions);
        return $query->pluck($column, $key);
    }

    /* --- PAGINATION --- */

    public function paginate(int $limit = 15, array $columns = ['*'], array $relations = [], array $conditions = [], string $orderBy = 'created_at', string $sortBy = 'desc'): LengthAwarePaginator
    {
        $query = $this->newQuery()->with($relations);
        $this->applyConditions($query, $conditions);
        return $query->orderBy($orderBy, $sortBy)->paginate($limit, $columns);
    }

    /* --- SOFT DELETE --- */

    public function restore(int|string $id): bool
    {
        $record = $this->newQuery()->onlyTrashed()->find($id);
        if ($record) {
            return $record->restore();
        }
        return false;
    }

    public function forceDelete(int|string $id): bool
    {
        $record = $this->newQuery()->withTrashed()->find($id);
        if ($record) {
            return $record->forceDelete();
        }
        return false;
    }
}
