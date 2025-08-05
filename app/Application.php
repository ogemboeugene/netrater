<?php

namespace App;

use Illuminate\Foundation\Application as LaravelApplication;

/**
 * NetRator WiFi Billing System Application
 * 
 * @package NetRator
 * @version 1.0.0
 */
class Application extends LaravelApplication
{
    /**
     * The NetRator version.
     */
    const VERSION = '1.0.0';

    /**
     * Get the version number of the application.
     */
    public function version(): string
    {
        return static::VERSION;
    }
}
