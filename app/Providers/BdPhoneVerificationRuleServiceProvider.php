<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

use App\Rules\BdPhoneVerificationRule;

class BdPhoneVerificationRuleServiceProvider extends ServiceProvider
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
        $alias = (new BdPhoneVerificationRule)->__toString();
        if ($alias) {
            \Validator::extend($alias, BdPhoneVerificationRule::class.'@passes', (new BdPhoneVerificationRule)->message());
        }
    }
}
