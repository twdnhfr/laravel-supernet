<?php

namespace Supernet\Client;

use Illuminate\Contracts\Debug\ExceptionHandler;
use Illuminate\Http\Client\Factory as HttpFactory;
use Illuminate\Support\ServiceProvider;

class SupernetClientServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(
            __DIR__.'/../config/supernet-client.php',
            'supernet-client'
        );

        $this->app->singleton(SupernetClient::class, function ($app) {
            return new SupernetClient(
                http: $app->make(HttpFactory::class),
                apiKey: (string) config('supernet-client.api_key'),
                apiUrl: (string) config('supernet-client.api_url'),
                environments: config('supernet-client.environments') ?? ['production'],
                reportQuietly: (bool) config('supernet-client.report_quietly', true),
                redactedFields: config('supernet-client.redacted_fields') ?? ['password', 'password_confirmation', '_token'],
                redactedHeaders: config('supernet-client.redacted_headers') ?? ['authorization', 'cookie', 'x-api-key', 'x-csrf-token'],
            );
        });
    }

    public function boot(): void
    {
        $this->publishes([
            __DIR__.'/../config/supernet-client.php' => config_path('supernet-client.php'),
        ], 'supernet-client-config');

        $this->registerExceptionHandler();
    }

    protected function registerExceptionHandler(): void
    {
        $handler = $this->app->make(ExceptionHandler::class);

        if (method_exists($handler, 'reportable')) {
            $handler->reportable(function (\Throwable $e) {
                $this->app->make(SupernetClient::class)->captureException($e);
            });
        }
    }
}
