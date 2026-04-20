<?php

namespace Tests;

use App\ORM\OtherModel;
use Illuminate\Support\Facades\File;
use Orchestra\Testbench\TestCase as Orchestra;
use Stemizer\LaravelDomainRepositories\DomainRepositoriesServiceProvider;

abstract class TestCase extends Orchestra
{
    protected function getPackageProviders($app): array
    {
        return [
            DomainRepositoriesServiceProvider::class,
        ];
    }

    protected function defineEnvironment($app): void
    {
        $app->useAppPath(__DIR__ . '/Fixtures/app');

        $app['config']->set('app.env', 'testing');

        $app['config']->set('database.default', 'testing');
        $app['config']->set('database.connections.testing', [
            'driver' => 'sqlite',
            'database' => ':memory:',
            'prefix' => '',
            'foreign_key_constraints' => true,
        ]);

        // Defaults
        $app['config']->set('domain_repositories.default_driver', 'Eloquent');
        $app['config']->set('domain_repositories.default_binding', 'bind');


        // Eloquent & bind
        $app['config']->set('domain_repositories.domains.Foo.driver', 'Eloquent');
        $app['config']->set('domain_repositories.domains.Foo.binding', 'bind');

        // Eloquent & singleton
        $app['config']->set('domain_repositories.domains.Bar.driver', 'Eloquent');
        $app['config']->set('domain_repositories.domains.Bar.binding', 'singleton');

        // AnotherOrm & singleton
        $app['config']->set('domain_repositories.domains.Baz.driver', 'AnotherOrm');
        $app['config']->set('domain_repositories.domains.Baz.binding', 'singleton');
    }

    protected function setUp(): void
    {
        parent::setUp();

        File::delete(base_path('bootstrap/cache/domain_repository_binds.php'));

        // Initialize OtherModel with PDO connection
        OtherModel::setPdo($this->app['db']->connection('testing')->getPdo());

        $this->loadMigrationsFrom(__DIR__ . '/Fixtures/database/migrations');

        $this->artisan('migrate', [
            '--database' => 'testing',
        ])->run();
    }

    protected function tearDown(): void
    {
        File::delete(base_path('bootstrap/cache/domain_repository_binds.php'));

        parent::tearDown();
    }
}