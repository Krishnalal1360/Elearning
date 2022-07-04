<?php
namespace App\Repositories;

use Illuminate\Support\ServiceProvider;

class SmsServiceProvider extends ServiceProvider
{
    public function boot() {}

    public function register()
    {
        $this->app->bind(
            \App\Repositories\SmsRepositoryInterface::class,
            \App\Repositories\SmsRepository::class
        );
    }
}
