<?php

use App\Domains\Foo\RepositoryContract\FooRepository;

it('performs repository CRUD operations against in-memory sqlite', function (): void {
    $repository = app(FooRepository::class);

    $created = $repository->create([
        'name' => 'Alpha',
    ]);

    expect($created->id)->not->toBeNull()
        ->and($repository->getAll())->toHaveCount(1)
        ->and($repository->getItem($created->id)?->name)->toBe('Alpha');

    $updated = $repository->update($created->id, [
        'name' => 'Beta',
    ]);

    expect($updated?->name)->toBe('Beta')
        ->and($repository->getItem($created->id)?->name)->toBe('Beta');

    $deleted = $repository->delete($created->id);

    expect($deleted)->toBeTrue()
        ->and($repository->getItem($created->id))->toBeNull()
        ->and($repository->getAll())->toHaveCount(0);
});