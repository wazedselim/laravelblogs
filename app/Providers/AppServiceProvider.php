<?php

namespace App\Providers;

use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {

        if (!Schema::hasTable('settings')) {
            return;
        }

        $smtp = get_settings();

        if (!empty($smtp->smtp_host) && !empty($smtp->smtp_user)) {
            Config::set('mail.mailers.smtp', [
                'transport'  => 'smtp',
                'host'       => $smtp->smtp_host,
                'port'       => $smtp->smtp_port ?? 587,
                'encryption' => $smtp->smtp_encryption ?? 'tls',
                'username'   => $smtp->smtp_user,
                'password'   => $smtp->smtp_password,
                'timeout'    => null,
            ]);

            // global "from" config
            Config::set('mail.from.address', $smtp->smtp_user ?? 'no-reply@example.com');
            Config::set('mail.from.name', $smtp->site_name ?? config('app.name'));
        }


        //Paginator::useBootstrapFive();
    }
}
