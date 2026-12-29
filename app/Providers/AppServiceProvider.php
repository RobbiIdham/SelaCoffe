<?php

namespace App\Providers;

use App\Enums\UserRole;
use App\Models\Gallery;
use App\Models\MediaAsset;
use App\Models\MenuCategory;
use App\Models\MenuItem;
use App\Models\Promotion;
use App\Models\SiteSetting;
use App\Models\Testimonial;
use App\Models\User;
use App\Observers\ContentCacheObserver;
use App\Services\AuditLogger;
use App\Services\PublicContentService;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Str;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->singleton(AuditLogger::class);
        $this->app->singleton(PublicContentService::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Carbon::setLocale(config('app.locale', 'id'));

        $this->registerGates();
        $this->registerCacheInvalidation();
        $this->registerRateLimiters();
        $this->registerViewComposers();
    }

    private function registerGates(): void
    {
        Gate::define('manage-content', fn (User $user): bool => $user->isOwner());
        Gate::define('manage-site-settings', fn (User $user): bool => $user->isOwner());
        Gate::define('manage-users', fn (User $user): bool => $user->isOwner());
        Gate::define('view-audit-logs', fn (User $user): bool => $user->isOwner());
        Gate::define('manage-media', fn (User $user): bool => $user->isOwner());
        Gate::define('access-cms', fn (User $user): bool => in_array($user->role, [UserRole::Owner, UserRole::Staff], true) && $user->is_active);
    }

    private function registerCacheInvalidation(): void
    {
        $models = [
            SiteSetting::class,
            MediaAsset::class,
            MenuCategory::class,
            MenuItem::class,
            Promotion::class,
            Gallery::class,
            Testimonial::class,
        ];

        foreach ($models as $model) {
            $model::observe(ContentCacheObserver::class);
        }
    }

    private function registerRateLimiters(): void
    {
        RateLimiter::for('login', function (Request $request) {
            $key = Str::transliterate(Str::lower((string) $request->input('email'))).'|'.$request->ip();

            return Limit::perMinute(5)->by($key)->response(
                fn () => response()->view('auth.login', [
                    'throttled' => 'Terlalu banyak percobaan masuk. Silakan coba lagi dalam 1 menit.',
                ], 429)
            );
        });

        RateLimiter::for('reservations', function (Request $request) {
            return Limit::perMinute(5)->by($request->ip())->response(
                fn (Request $request) => redirect()
                    ->to(route('home').'#reservasi')
                    ->withInput($request->except(['_token', 'website']))
                    ->withErrors(['reservation' => 'Terlalu banyak pengajuan reservasi dari perangkat ini. Silakan coba lagi dalam 1 menit atau hubungi kami via WhatsApp.'])
            );
        });
    }

    private function registerViewComposers(): void
    {
        View::composer('layouts.admin', function ($view): void {
            $view->with('adminMediaAssets', MediaAsset::query()->orderByDesc('id')->get());
        });
    }
}
