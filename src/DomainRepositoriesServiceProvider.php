<?php

namespace Stemizer\LaravelDomainRepositories;

use Illuminate\Support\ServiceProvider;
use Stemizer\LaravelDomainRepositories\Console\ClearRepositoryCache;

class DomainRepositoriesServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(
            __DIR__ . '/../config/domain_repositories.php',
            'domain_repositories'
        );
    }

    public function boot(): void
    {
        if ($this->app->runningInConsole()) {
            $this->publishes([
                __DIR__ . '/../config/domain_repositories.php' => config_path('domain_repositories.php'),
            ], 'domain-repositories-config');

            $this->commands([ClearRepositoryCache::class]);
            $this->optimizes(clear: 'domain-repositories:clear', key: 'domain-repositories');
        }

        RepositoryHelper::registerDomainRepositories($this->app);
    }
}