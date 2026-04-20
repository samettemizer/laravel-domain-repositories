<?php

namespace App\Domains\Foo\Repository;

use App\Domains\Foo\Models\Example;
use App\Domains\Foo\RepositoryContract\FooRepository;
use App\Repository\DefaultEloquent;

class FooEloquent extends DefaultEloquent implements FooRepository
{
    public function __construct(Example $model)
    {
        $this->model = $model;
    }
}