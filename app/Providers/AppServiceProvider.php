<?php

namespace App\Providers;

use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // There must be a more elegant way of doing this.
        app()->instance('mbUcFirst', function ($string) {
            return mb_strtoupper(mb_substr($string, 0, 1)) . mb_strtolower(mb_substr($string, 1, mb_strlen($string)));
        });
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Build links from APP_URL, not from the current request. Otherwise, a
        // request to /index.php/... (or plain http behind a TLS proxy) would
        // leave its prefix and scheme in the links stored in the page cache.
        $appUrl = config('app.url');
        URL::forceRootUrl($appUrl);
        URL::forceScheme(parse_url($appUrl, PHP_URL_SCHEME));
    }
}
