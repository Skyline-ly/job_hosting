<?php

namespace App\Providers;

use Illuminate\Auth\Events\Registered;
use Illuminate\Auth\Events\Login;
use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;
use App\Listeners\PublishPendingPost;

class EventServiceProvider extends ServiceProvider
{
    protected $listen = [
        Registered::class => [
            PublishPendingPost::class,
        ],
        Login::class => [
            PublishPendingPost::class,
        ],
    ];
}
