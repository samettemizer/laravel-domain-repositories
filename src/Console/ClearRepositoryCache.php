<?php

namespace Stemizer\LaravelDomainRepositories\Console;

use Illuminate\Console\Command;
use Illuminate\Filesystem\Filesystem;

class ClearRepositoryCache extends Command
{
    protected $signature = 'domain-repositories:clear';

    protected $description = 'Remove the domain repository binding cache';

    public function handle(Filesystem $files): int
    {
        $path = $this->laravel->basePath('bootstrap/cache/domain_repository_binds.php');

        if ($files->exists($path) && ! $files->delete($path)) {
            $this->components->error('Could not remove the domain repository binding cache.');

            return self::FAILURE;
        }

        $this->components->info('Domain repository binding cache cleared.');

        return self::SUCCESS;
    }
}
