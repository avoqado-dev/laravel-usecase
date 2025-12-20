<?php

declare(strict_types=1);

namespace AvoqadoDev\UseCase\Console;

use Illuminate\Console\Command;
use Illuminate\Filesystem\Filesystem;
use Illuminate\Support\Str;

class MakeUseCaseCommand extends Command
{
    protected $signature = 'make:usecase {name : The name of the use case}
                            {--module= : The module name (optional)}
                            {--entity= : The entity name (optional)}
                            {--transaction : Add database transaction support}
                            {--cache : Add caching support}
                            {--lock : Add atomic lock support}
                            {--force : Overwrite existing files}';

    protected $description = 'Create a new use case request and handler';

    public function __construct(private readonly Filesystem $files)
    {
        parent::__construct();
    }

    public function handle(): int
    {
        $name = $this->argument('name');
        assert(is_string($name));

        $module = $this->option('module');
        $entity = $this->option('entity');

        // Ensure options are strings or null
        if ($module !== null && ! is_string($module)) {
            $module = null;
        }
        if ($entity !== null && ! is_string($entity)) {
            $entity = null;
        }

        // Parse the name to extract module/entity if not provided
        if (! $module || ! $entity) {
            $this->parseNameComponents($name, $module, $entity);
        }

        assert(is_string($module));
        assert(is_string($entity));

        $useCaseName = Str::studly($name);
        $moduleName = Str::studly($module);
        $entityName = Str::studly($entity);

        // Determine the directory structure
        $baseDir = app_path("UseCases/{$moduleName}/{$entityName}/{$useCaseName}");

        if (! $this->option('force') && $this->files->exists("{$baseDir}/{$useCaseName}.php")) {
            $this->components->error("Use case [{$useCaseName}] already exists!");

            return self::FAILURE;
        }

        // Create directory if it doesn't exist
        if (! $this->files->isDirectory($baseDir)) {
            $this->files->makeDirectory($baseDir, 0755, true);
        }

        // Generate Request class
        $this->generateRequest($baseDir, $useCaseName, $moduleName, $entityName);

        // Generate Handler class
        $this->generateHandler($baseDir, $useCaseName, $moduleName, $entityName);

        $this->components->info("Use case [{$useCaseName}] created successfully!");
        $this->newLine();
        $this->components->twoColumnDetail('Request', "app/UseCases/{$moduleName}/{$entityName}/{$useCaseName}/{$useCaseName}.php");
        $this->components->twoColumnDetail('Handler', "app/UseCases/{$moduleName}/{$entityName}/{$useCaseName}/{$useCaseName}Handler.php");

        return self::SUCCESS;
    }

    private function parseNameComponents(string $name, ?string &$module, ?string &$entity): void
    {
        // Handle formats like: Users.CreateUser, CreateUser, Users/CreateUser
        $parts = preg_split('/[.\/]/', $name);

        // preg_split can return false on error, handle it
        if ($parts === false) {
            $parts = [$name];
        }

        $count = count($parts);

        if ($count === 3) {
            // Format: Module.Entity.UseCase
            [$module, $entity, $_] = $parts;
        } elseif ($count === 2) {
            // Format: Entity.UseCase or Module.UseCase
            [$module, $entity] = $parts;
        } else {
            // Single name - ask for module and entity
            if (! $module) {
                $module = $this->ask('What is the module name? (e.g., Conversions, Contacts)');
                assert(is_string($module));
            }
            if (! $entity) {
                $entity = $this->ask('What is the entity name? (e.g., Leads, Users)');
                assert(is_string($entity));
            }
        }
    }

    private function generateRequest(string $baseDir, string $name, string $module, string $entity): void
    {
        $stub = $this->getRequestStub();

        $namespace = "App\\UseCases\\{$module}\\{$entity}\\{$name}";
        $interfaces = ['Request'];
        $interfaceUses = ['use AvoqadoDev\\UseCase\\Contracts\\Request;'];

        // Add optional interfaces
        if ($this->option('transaction')) {
            $interfaces[] = 'UsesDatabaseTransaction';
            $interfaceUses[] = 'use AvoqadoDev\\UseCase\\Contracts\\UsesDatabaseTransaction;';
        }

        if ($this->option('cache')) {
            $interfaces[] = 'Cacheable';
            $interfaceUses[] = 'use AvoqadoDev\\UseCase\\Contracts\\Cacheable;';
            $interfaceUses[] = 'use DateInterval;';
        }

        if ($this->option('lock')) {
            $interfaces[] = 'UsesAtomicLock';
            $interfaceUses[] = 'use AvoqadoDev\\UseCase\\Contracts\\UsesAtomicLock;';
        }

        $replacements = [
            '{{ namespace }}' => $namespace,
            '{{ class }}' => $name,
            '{{ handler }}' => "{$name}Handler",
            '{{ interfaces }}' => implode(', ', $interfaces),
            '{{ interfaceUses }}' => implode("\n", $interfaceUses),
            '{{ methods }}' => $this->generateInterfaceMethods(),
        ];

        $content = str_replace(array_keys($replacements), array_values($replacements), $stub);

        $this->files->put("{$baseDir}/{$name}.php", $content);
    }

    private function generateHandler(string $baseDir, string $name, string $module, string $entity): void
    {
        $stub = $this->getHandlerStub();

        $namespace = "App\\UseCases\\{$module}\\{$entity}\\{$name}";

        $replacements = [
            '{{ namespace }}' => $namespace,
            '{{ class }}' => "{$name}Handler",
            '{{ request }}' => $name,
        ];

        $content = str_replace(array_keys($replacements), array_values($replacements), $stub);

        $this->files->put("{$baseDir}/{$name}Handler.php", $content);
    }

    private function generateInterfaceMethods(): string
    {
        $methods = [];

        if ($this->option('transaction')) {
            $methods[] = <<<'PHP'

    public function transactionAttempts(): int
    {
        return 1;
    }
PHP;
        }

        if ($this->option('cache')) {
            $methods[] = <<<'PHP'

    public function cacheKey(): string
    {
        // TODO: Implement cache key logic
        return 'cache_key';
    }

    public function ttl(): DateInterval
    {
        return new DateInterval('PT1H'); // 1 hour
    }
PHP;
        }

        if ($this->option('lock')) {
            $methods[] = <<<'PHP'

    public function lockKey(): string
    {
        // TODO: Implement lock key logic
        return 'lock_key';
    }

    public function lockWaitSeconds(): int
    {
        return 10;
    }
PHP;
        }

        return implode("\n", $methods);
    }

    private function getRequestStub(): string
    {
        return <<<'PHP'
<?php

declare(strict_types=1);

namespace {{ namespace }};

{{ interfaceUses }}

/**
 * @see {{ handler }}
 *
 * @implements Request<mixed>
 */
final readonly class {{ class }} implements {{ interfaces }}
{
    public function __construct(
        // TODO: Add constructor parameters
    ) {}
{{ methods }}
}

PHP;
    }

    private function getHandlerStub(): string
    {
        return <<<'PHP'
<?php

declare(strict_types=1);

namespace {{ namespace }};

use AvoqadoDev\UseCase\BusinessRules\Contracts\GuardsRules;
use AvoqadoDev\UseCase\Contracts\Request;
use AvoqadoDev\UseCase\Contracts\RequestHandler;

final readonly class {{ class }} implements RequestHandler
{
    public function __construct(
        private GuardsRules $guardsRules
    ) {}

    /**
     * @param {{ request }} $request
     */
    public function handle(Request $request): mixed
    {
        // TODO: Add business rule validation
        // $this->guardsRules->guard(
        //     new YourBusinessRule($request->value)
        // );

        // TODO: Implement use case logic

        return null;
    }
}

PHP;
    }
}
