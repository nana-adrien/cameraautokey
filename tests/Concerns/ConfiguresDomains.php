<?php

namespace Tests\Concerns;

use Illuminate\Contracts\Console\Kernel;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Bootstrap\LoadConfiguration;

/** Les routes dépendent des domaines : ils sont réglés avant leur chargement. */
trait ConfiguresDomains
{
    /** @return array<string, string> */
    abstract protected function domainConfig(): array;

    public function createApplication(): Application
    {
        $app = require Application::inferBasePath().'/bootstrap/app.php';

        $this->traitsUsedByTest = class_uses_recursive(static::class);

        $app->afterBootstrapping(LoadConfiguration::class, fn () => config($this->domainConfig()));

        $app->make(Kernel::class)->bootstrap();

        return $app;
    }
}
