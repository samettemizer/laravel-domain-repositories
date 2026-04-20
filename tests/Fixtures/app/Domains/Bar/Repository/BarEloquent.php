<?php

namespace App\Domains\Bar\Repository;

use App\Domains\Bar\Models\Example;
use App\Domains\Bar\RepositoryContract\BarRepository;
use App\Repository\DefaultEloquent;

class BarEloquent extends DefaultEloquent implements BarRepository
{
    public function __construct(Example $model)
    {
        $this->model = $model;
    }
}