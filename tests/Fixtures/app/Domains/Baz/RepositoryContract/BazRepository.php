<?php

namespace App\Domains\Baz\RepositoryContract;

use App\ORM\OtherModel;

interface BazRepository
{
    public function getAll(): array;

    public function getItem(int|string $id, array $cond = []): ?OtherModel;

    public function create(array $attrs): OtherModel;

    public function update(int|string $id, array $attrs, string $unique_attr = 'id'): ?OtherModel;

    public function delete(int|string $id): bool;
}


