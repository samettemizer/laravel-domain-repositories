<?php

use Illuminate\Support\Facades\File;
use Stemizer\LaravelDomainRepositories\RepositoryHelper;

it('creates the required domain directories', function (): void {
    $domainPath = sys_get_temp_dir() . '/ldr_' . bin2hex(random_bytes(8));

    File::deleteDirectory($domainPath);

    RepositoryHelper::ensureDomainDirectories($domainPath);

    foreach (RepositoryHelper::getRequiredDomainDirectories() as $directory) {
        expect(is_dir($domainPath . DIRECTORY_SEPARATOR . $directory))->toBeTrue();
    }

    File::deleteDirectory($domainPath);
});

it('rejects unsupported binding methods', function (): void {
    config()->set('domain_repositories.domains.Foo.binding', 'scoped');

    expect(fn () => RepositoryHelper::registerDomainRepositories($this->app))
        ->toThrow(
            InvalidArgumentException::class,
            'Unsupported binding method [scoped] for domain [Foo]. Allowed: bind, singleton.'
        );
});