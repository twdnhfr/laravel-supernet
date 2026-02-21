<?php

namespace Supernet\Client\Facades;

use Illuminate\Support\Facades\Facade;
use Supernet\Client\SupernetClient as SupernetClientBase;

/**
 * @method static void captureException(\Throwable $exception)
 *
 * @see \Supernet\Client\SupernetClient
 */
class SupernetClient extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return SupernetClientBase::class;
    }
}
