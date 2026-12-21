<?php

namespace Tests;

use Illuminate\Contracts\Config\Repository;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use Laravel\Fortify\Features;
use RuntimeException;

abstract class TestCase extends BaseTestCase
{
    public function createApplication(): Application
    {
        $app = parent::createApplication();
        $config = $app->make(Repository::class);
        $sqlite = $config->get('database.connections.sqlite');

        if (! $app->environment('testing')
            || $config->get('database.default') !== 'sqlite'
            || ($sqlite['driver'] ?? null) !== 'sqlite'
            || ($sqlite['database'] ?? null) !== ':memory:'
            || ! in_array($sqlite['url'] ?? null, [null, ''], true)) {
            throw new RuntimeException('Feature tests require the testing environment and an in-memory SQLite database. Check the PHPUnit configuration and test config cache.');
        }

        $config->set('database.connections', ['sqlite' => $sqlite]);

        return $app;
    }

    protected function skipUnlessFortifyHas(string $feature, ?string $message = null): void
    {
        if (! Features::enabled($feature)) {
            $this->markTestSkipped($message ?? "Fortify feature [{$feature}] is not enabled.");
        }
    }
}
