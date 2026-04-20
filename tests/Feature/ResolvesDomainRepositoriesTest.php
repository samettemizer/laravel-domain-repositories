<?php

use App\Domains\Bar\Repository\BarEloquent;
use App\Domains\Bar\RepositoryContract\BarRepository;
use App\Domains\Foo\Repository\FooEloquent;
use App\Domains\Foo\RepositoryContract\FooRepository;

it('registers repositories from domain conventions and config overrides', function (): void {
    $fooRepository = app(FooRepository::class);
    $barRepository = app(BarRepository::class);

    expect($fooRepository)->toBeInstanceOf(FooEloquent::class)
        ->and($barRepository)->toBeInstanceOf(BarEloquent::class);
});

it('uses bind as the default container strategy', function (): void {
    $first = app(FooRepository::class);
    $second = app(FooRepository::class);

    expect($first)->toBeInstanceOf(FooEloquent::class)
        ->and($second)->toBeInstanceOf(FooEloquent::class)
        ->and($first)->not->toBe($second);
});

it('can use singleton per domain', function (): void {
    $first = app(BarRepository::class);
    $second = app(BarRepository::class);

    expect($first)->toBeInstanceOf(BarEloquent::class)
        ->and($second)->toBeInstanceOf(BarEloquent::class)
        ->and($first)->toBe($second);
});