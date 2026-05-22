<?php

namespace App\Providers;

use App\Models\Setting;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Stripe\StripeClient;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // Bind Stripe singleton — only initialise when a secret key is configured
        $this->app->singleton(StripeClient::class, function () {
            $secret = config('services.stripe.secret');
            if (empty($secret)) {
                return null; // Stripe not configured; callers must null-check
            }
            return new StripeClient($secret);
        });
    }

    public function boot(): void
    {
        // Share cart count with all views
        View::composer('*', function ($view) {
            if (! app()->runningInConsole()) {
                $view->with('_cartCount', app(\App\Services\CartService::class)->getItemCount());
            }
        });

        // Custom Blade directives
        Blade::directive('money', function ($expression) {
            return "<?php echo money($expression); ?>";
        });

        Blade::directive('setting', function ($expression) {
            return "<?php echo e(setting($expression)); ?>";
        });

        // Guest-only middleware
        $this->app['router']->aliasMiddleware('guest', \App\Http\Middleware\RedirectIfAuthenticated::class);
    }
}
