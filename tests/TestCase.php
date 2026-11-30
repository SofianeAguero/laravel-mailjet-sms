<?php

namespace Lab404\LaravelMailjetSms\Tests;

use Lab404\LaravelMailjetSms\ServiceProvider;
use Orchestra\Testbench\TestCase as Orchestra;

abstract class TestCase extends Orchestra
{
    protected function getPackageProviders($app): array
    {
        return [ServiceProvider::class];
    }

    protected function defineEnvironment($app): void
    {
        $app['config']->set('mailjetsms.token', 'test-token');
        $app['config']->set('mailjetsms.from', 'MYAPP');
    }
}
