<?php

namespace App\Repositories\Eloquent;

use App\Repositories\Contracts\BaseRepositoryInterface;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Cài đặt Eloquent cho các thao tác CRUD chung. Repository con khai báo model qua model().
 */
abstract class BaseRepository implements BaseRepositoryInterface
{
    /** @return class-string<Model> */
    abstract protected function model(): string;

    protected function query(): Builder
    {
        return ($this->model())::query();
    }

    public function find(int|string $id): ?Model
    {
        return $this->query()->find($id);
    }

    public function findOrFail(int|string $id): Model
    {
        return $this->query()->findOrFail($id);
    }

    public function all(): Collection
    {
        return $this->query()->get();
    }

    public function create(array $attributes): Model
    {
        return $this->query()->create($attributes);
    }

    public function update(Model $model, array $attributes): Model
    {
        $model->update($attributes);

        return $model;
    }

    public function delete(Model $model): bool
    {
        return (bool) $model->delete();
    }

    public function forceSave(Model $model, array $attributes): Model
    {
        $model->forceFill($attributes)->save();

        return $model;
    }
}
