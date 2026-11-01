<?php

use App\Domains\Foo\Repository\FooEloquent;
use App\Domains\Foo\RepositoryContract\FooRepository;
use Stemizer\LaravelDomainRepositories\RepositoryHelper;

it('reuses cached bindings until optimize clear allows a changed override', function (): void {
    $originalEnv = $this->app['env'];
    $this->app['env'] = 'production';

    try {
        $cacheFile = base_path('bootstrap/cache/domain_repository_binds.php');
        RepositoryHelper::registerDomainRepositories($this->app);
        expect($cacheFile)->toBeFile()
            ->and(app(FooRepository::class))->toBeInstanceOf(FooEloquent::class)
            ->and(app(FooRepository::class))->not->toBe(app(FooRepository::class));

        config(['domain_repositories.domains.Foo.binding' => 'singleton']);
        RepositoryHelper::registerDomainRepositories($this->app);
        expect(app(FooRepository::class))->not->toBe(app(FooRepository::class));

        $this->artisan('optimize:clear')->assertSuccessful();
        expect($cacheFile)->not->toBeFile();

        RepositoryHelper::registerDomainRepositories($this->app);
        expect($cacheFile)->toBeFile()
            ->and(app(FooRepository::class))->toBeInstanceOf(FooEloquent::class)
            ->and(app(FooRepository::class))->toBe(app(FooRepository::class));

        config(['domain_repositories.domains.Foo.binding' => 'bind']);
        RepositoryHelper::registerDomainRepositories($this->app);
        expect(app(FooRepository::class))->toBe(app(FooRepository::class));
    } finally {
        $this->app['env'] = $originalEnv;
    }
});