<?php

namespace App\Providers;

use Illuminate\Mail\MailManager;
use Illuminate\Support\ServiceProvider;
use Symfony\Component\Mailer\Bridge\Sendgrid\Transport\SendgridTransportFactory;
use Symfony\Component\Mailer\Transport\Dsn;

class SendGridMailServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        $this->app->make(MailManager::class)->extend('sendgrid', function ($config) {
            $factory = new SendgridTransportFactory();
            $dsn     = Dsn::fromString(env('MAILER_DSN'));

            return $factory->create($dsn);
        });
    }
}
