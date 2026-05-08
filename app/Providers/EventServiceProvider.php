<?php

namespace App\Providers;

use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;
use App\Listeners\SendUserCreatedEmail;

class EventServiceProvider extends ServiceProvider
{
    /**
     * The event to listener mappings for the application.
     */

 protected $listen = [
    \App\Events\UserCreated::class => [
        SendUserCreatedEmail::class,
    ],
];

    /**
     * Register services.
     */

    public function boot(): void
    {
        //
    }
}