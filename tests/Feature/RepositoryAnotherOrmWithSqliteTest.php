<?php


use App\Domains\Baz\RepositoryContract\BazRepository;
use App\Domains\Baz\Repository\BazAnotherOrm;

it('performs repository CRUD operations with AnotherOrm driver against in-memory sqlite', function (): void {
    $repository = app(BazRepository::class);

    $created = $repository->create([
        'name' => 'Baz Alpha',
    ]);

    expect($created->id)->not->toBeNull()
        ->and($repository->getAll())->toHaveCount(1)
        ->and($repository->getItem($created->id)?->name)->toBe('Baz Alpha');

    $updated = $repository->update($created->id, [
        'name' => 'Baz Beta',
    ]);

    expect($updated?->name)->toBe('Baz Beta')
        ->and($repository->getItem($created->id)?->name)->toBe('Baz Beta');

    $deleted = $repository->delete($created->id);

    expect($deleted)->toBeTrue()
        ->and($repository->getItem($created->id))->toBeNull()
        ->and($repository->getAll())->toHaveCount(0);
});


it('can be registered explicitly with app singleton like Laravel runtime', function (): void {
    $this->app->singleton(BazRepository::class, BazAnotherOrm::class);

    $first = app(BazRepository::class);
    $second = app(BazRepository::class);

    expect($first)->toBeInstanceOf(BazAnotherOrm::class)
        ->and($second)->toBeInstanceOf(BazAnotherOrm::class)
        ->and($first)->toBe($second);
});

