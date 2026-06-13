<?php

namespace DompetX\Laravel;

use DompetX\Client;
use Illuminate\Support\ServiceProvider;

class DompetxServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__ . '/../config/dompetx.php', 'dompetx');

        $this->app->singleton(Client::class, function () {
            return new Client(
                apiKey: (string) config('dompetx.api_key'),
                baseUrl: (string) config('dompetx.base_url'),
                timeoutSeconds: (int) config('dompetx.timeout')
            );
        });

        $this->app->alias(Client::class, 'dompetx');
    }

    public function boot(): void
    {
        $this->publishes([
            __DIR__ . '/../config/dompetx.php' => config_path('dompetx.php'),
        ], 'dompetx-config');
    }
}

