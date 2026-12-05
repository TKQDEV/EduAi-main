<?php

namespace App\Repositories\Contracts;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Các thao tác dữ liệu dùng chung cho mọi repository.
 * Repository là nơi DUY NHẤT viết truy vấn Eloquent; service chỉ gọi qua interface.
 */
interface BaseRepositoryInterface
{
    public function find(int|string $id): ?Model;

    public function findOrFail(int|string $id): Model;

    /** @return Collection<int, Model> */
    public function all(): Collection;

    /** @param  array<string, mixed>  $attributes */
    public function create(array $attributes): Model;

    /** @param  array<string, mixed>  $attributes */
    public function update(Model $model, array $attributes): Model;

    public function delete(Model $model): bool;

    /**
     * Ghi cả thuộc tính không nằm trong $fillable (status, is_featured, is_hidden...) bằng forceFill()->save().
     *
     * @param  array<string, mixed>  $attributes
     */
    public function forceSave(Model $model, array $attributes): Model;
}
