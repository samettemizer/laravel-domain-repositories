<?php

namespace App\RepositoryContract;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;

interface DefaultDomainRepository
{
    public function getAll(): Collection;

    public function getItem(int|string $id, array $cond = []): ?Model;

    public function create(array $attrs): Model;

    public function update(int|string $id, array $attrs, string $unique_attr = 'id'): ?Model;

    public function delete(int|string $id): bool;
}