<?php

namespace App\Domains\Baz\Repository;

use App\Domains\Baz\Models\Example;
use App\Domains\Baz\RepositoryContract\BazRepository;
use App\ORM\OtherModel;

class BazAnotherOrm implements BazRepository
{
    protected OtherModel $model;

    public function __construct(Example $model)
    {
        $this->model = $model;
    }

    public function getItem(int|string $id, array $cond = []): ?OtherModel
    {
        $query = $this->model->query();

        if ($cond !== []) {
            $query->where($cond);
        }

        return $query->find($id);
    }

    public function getAll(): array
    {
        return $this->model->query()->get();
    }

    public function create(array $attrs): OtherModel
    {
        return $this->model->query()->create($attrs);
    }

    public function update(int|string $id, array $attrs, string $unique_attr = 'id'): ?OtherModel
    {
        if ($attrs === []) {
            return null;
        }

        $item = $this->model->query()->where([$unique_attr => $id])->first();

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

        return $item->delete();
    }
}

