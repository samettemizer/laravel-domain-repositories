<?php

use App\Domains\Foo\Repository\FooEloquent;
use App\Domains\Foo\RepositoryContract\FooRepository;
use Illuminate\Support\Facades\File;
use Stemizer\LaravelDomainRepositories\RepositoryHelper;

it('writes and reuses the generated cache file outside local environments', function (): void {
    // Change environment to production to trigger cache writing
    $originalEnv = $this->app['env'];
    $this->app['env'] = 'production';

    $cacheFile = base_path('bootstrap/cache/domain_repository_binds.php');

    // Clean up any existing cache file
    File::delete($cacheFile);

    // First registration should write cache
    RepositoryHelper::registerDomainRepositories($this->app);

    expect($cacheFile)->toBeFile()
        ->and(file_get_contents($cacheFile))->toContain('FooRepository')
        ->and(file_get_contents($cacheFile))->toContain('FooEloquent');

    // Second registration should reuse cache
    RepositoryHelper::registerDomainRepositories($this->app);

    expect(app(FooRepository::class))->toBeInstanceOf(FooEloquent::class);

    // Cleanup
    File::delete($cacheFile);
    $this->app['env'] = $originalEnv;
});