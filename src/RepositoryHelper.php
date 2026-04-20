<?php

namespace Stemizer\LaravelDomainRepositories;

use Illuminate\Contracts\Foundation\Application;
use Illuminate\Support\Facades\File;
use InvalidArgumentException;

class RepositoryHelper
{
    public const DOMAIN_DIRECTORIES = [
        'Console',
        'Enums',
        'Events',
        'Exceptions',
        'Helpers',
        'Http',
        'Jobs',
        'Listeners',
        'Models',
        'Observers',
        'Providers',
        'Services',
        'Repository',
        'RepositoryContract',
    ];

    public static function register(Application $app): void
    {
        self::registerDomainRepositories($app);
    }

    /**
     * Repository binding rules:
     *
     * Contract : App\Domains\{Domain}\RepositoryContract\{Domain}Repository
     * Concrete : App\Domains\{Domain}\Repository\{Domain}{Driver}
     *
     * Examples:
     * FooRepository => FooEloquent
     * FooRepository => FooAnotherOrm
     */
    public static function registerDomainRepositories(Application $app): void
    {
        $cacheFile = base_path('bootstrap/cache/domain_repository_binds.php');

        if (self::shouldUseCache($app) && self::loadBindingsFromCache($app, $cacheFile)) {
            return;
        }

        $domainsPath = app_path('Domains');

        if (!is_dir($domainsPath)) {
            return;
        }

        $bindings = [];

        foreach (File::directories($domainsPath) as $domainPath) {
            $domainName = basename($domainPath);

            $contractClass = self::buildDomainContractClass($domainName);

            if (!interface_exists($contractClass)) {
                continue;
            }

            $driver = self::getDomainDriver($domainName);

            $concreteClass = self::buildDomainConcreteClass($domainName, $driver);

            if (!class_exists($concreteClass)) {
                continue;
            }

            $bindingMethod = self::getDomainBindingMethod($domainName);

            self::applyBinding(
                app: $app,
                bindingMethod: $bindingMethod,
                abstract: $contractClass,
                concrete: $concreteClass
            );

            $bindings[] = self::buildBindingPhpLine(
                bindingMethod: $bindingMethod,
                abstract: $contractClass,
                concrete: $concreteClass
            );
        }

        if (self::shouldUseCache($app)) {
            self::writeBindingsCache($cacheFile, $bindings);
        }
    }

    public static function getRequiredDomainDirectories(): array
    {
        return self::DOMAIN_DIRECTORIES;
    }

    public static function ensureDomainDirectories(string $domainPath): void
    {
        foreach (self::DOMAIN_DIRECTORIES as $directory) {
            File::ensureDirectoryExists(
                rtrim($domainPath, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR . $directory
            );
        }
    }

    private static function buildDomainContractClass(string $domainName): string
    {
        return 'App\\Domains\\' . $domainName . '\\RepositoryContract\\' . $domainName . 'Repository';
    }

    private static function buildDomainConcreteClass(string $domainName, string $driver): string
    {
        return 'App\\Domains\\' . $domainName . '\\Repository\\' . $domainName . $driver;
    }

    private static function getDomainDriver(string $domainName): string
    {
        $driver = config(
            'domain_repositories.domains.' . $domainName . '.driver',
            config('domain_repositories.default_driver', 'Eloquent')
        );

        if (!is_string($driver) || trim($driver) === '') {
            throw new InvalidArgumentException("Invalid repository driver for domain [{$domainName}].");
        }

        return trim($driver);
    }

    private static function getDomainBindingMethod(string $domainName): string
    {
        $bindingMethod = config(
            'domain_repositories.domains.' . $domainName . '.binding',
            config('domain_repositories.default_binding', 'bind')
        );

        return self::normalizeBindingMethod($bindingMethod, "domain [{$domainName}]");
    }

    private static function normalizeBindingMethod(mixed $bindingMethod, string $context): string
    {
        if (!is_string($bindingMethod)) {
            throw new InvalidArgumentException("Invalid binding method for {$context}.");
        }

        $bindingMethod = trim($bindingMethod);

        $bindingOptions = config('domain_repositories.binding_options');

        if (!is_array($bindingOptions) || $bindingOptions === []) {
            throw new InvalidArgumentException('Invalid binding options configuration.');
        }

        $bindingOptions = array_values(array_filter($bindingOptions, fn ($option) => is_string($option) && trim($option) !== ''));

        if ($bindingOptions === []) {
            throw new InvalidArgumentException('Invalid binding options configuration.');
        }

        if (!in_array($bindingMethod, $bindingOptions, true)) {
            throw new InvalidArgumentException(
                sprintf(
                    'Unsupported binding method [%s] for %s. Allowed: %s.',
                    $bindingMethod,
                    $context,
                    implode(', ', $bindingOptions)
                )
            );
        }

        return $bindingMethod;
    }

    private static function applyBinding(
        Application $app,
        string $bindingMethod,
        string $abstract,
        string $concrete
    ): void {
        $app->{$bindingMethod}($abstract, $concrete);
    }

    private static function buildBindingPhpLine(
        string $bindingMethod,
        string $abstract,
        string $concrete
    ): string {
        return sprintf(
            '$app->%s(\%s::class, \%s::class);',
            $bindingMethod,
            $abstract,
            $concrete
        );
    }

    private static function shouldUseCache(Application $app): bool
    {
        return ! $app->environment(['local', 'testing']);
    }

    private static function loadBindingsFromCache(Application $app, string $cacheFile): bool
    {
        if (!file_exists($cacheFile)) {
            return false;
        }

        require $cacheFile;

        return true;
    }

    private static function writeBindingsCache(string $cacheFile, array $bindings): void
    {
        File::ensureDirectoryExists(dirname($cacheFile));

        $content = "<?php\n" . implode("\n", $bindings) . "\n";

        file_put_contents($cacheFile, $content);
    }
}