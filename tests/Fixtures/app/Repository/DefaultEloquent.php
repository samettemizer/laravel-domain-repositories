<?php

namespace App\Repository;

use App\RepositoryContract\DefaultDomainRepository;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;

class DefaultEloquent implements DefaultDomainRepository
{
    protected Model $model;

    public function getItem(int|string $id, array $cond = []): ?Model
    {
        $query = $this->model->newQuery();

        if ($cond !== []) {
            $query->where($cond);
        }

        return $query->find($id);
    }

    public function getAll(): Collection
    {
        return $this->model->newQuery()->get();
    }

    public function create(array $attrs): Model
    {
        return $this->model->newQuery()->create($attrs);
    }

    public function update(int|string $id, array $attrs, string $unique_attr = 'id'): ?Model
    {
        if ($attrs === []) {
            return null;
        }

        $item = $this->model->newQuery()->where($unique_attr, $id)->first();

        if ($item === null) {
            return null;
        }

        $item->fill($attrs);
        $item->save();

        return $item->refresh();
    }

    public function delete(int|string $id): bool
    {
        $item = $this->getItem($id);

        if ($item === null) {
            return false;
        }

        return (bool) $item->delete();
    }
}