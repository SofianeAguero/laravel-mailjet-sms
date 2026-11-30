<?php

namespace Lab404\LaravelMailjetSms;

use Illuminate\Contracts\Foundation\Application;
use Illuminate\Http\Client\Factory as HttpFactory;

class ServiceProvider extends \Illuminate\Support\ServiceProvider
{
    protected string $configName = 'mailjetsms';

    public function register(): void
    {
        $this->mergeConfigFrom($this->configPath(), $this->configName);

        $this->app->singleton(MailjetSms::class, function (Application $app) {
            return new MailjetSms(
                $app->make(HttpFactory::class),
                (array) $app['config']->get($this->configName, []),
            );
        });

        $this->app->alias(MailjetSms::class, 'mailjetsms');
    }

    public function boot(): void
    {
        if ($this->app->runningInConsole()) {
            $this->publishes([
                $this->configPath() => config_path($this->configName.'.php'),
            ], 'config');
        }
    }

    protected function configPath(): string
    {
        return __DIR__.'/../config/'.$this->configName.'.php';
    }
}
