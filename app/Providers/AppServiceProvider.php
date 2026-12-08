<?php

namespace App\Providers;

use App\Services\CodeSenders\EmailCodeSender;
use App\Services\CodeSenders\PhoneCodeSender;
use Dedoc\Scramble\Scramble;
use Dedoc\Scramble\Support\Generator\OpenApi;
use Dedoc\Scramble\Support\Generator\SecurityScheme;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;
use Route;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind('code.sender.email', EmailCodeSender::class);
        $this->app->bind('code.sender.phone', PhoneCodeSender::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Route::pattern('book', '[0-9]+');
        Route::pattern('author', '[0-9]+');
        Route::pattern('review', '[0-9]+');

        RateLimiter::for('send-code', function (Request $request): Limit {
            $contact = (string) $request->input('contact', '');

            return Limit::perMinute(1)->by($contact . '|' . $request->ip());
        });

        Scramble::configure()
            ->withDocumentTransformers(function (OpenApi $openApi): void {
                $openApi->secure(
                    SecurityScheme::http('bearer')
                );
            });
    }
}
