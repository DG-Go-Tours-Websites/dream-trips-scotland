<?php

namespace App\Providers;

use App\Models\Package;
use App\Support\Site;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->scoped(Site::class);
    }

    public function boot(): void
    {
        // Fail loudly during development on lazy loading (N+1 queries).
        Model::preventLazyLoading(! $this->app->isProduction());

        // Hosting that terminates HTTPS in front of PHP must still produce https:// links.
        if (str_starts_with((string) config('app.url'), 'https://')) {
            URL::forceScheme('https');
        }

        // Staff area components: <x-admin::field>.
        Blade::anonymousComponentPath(resource_path('views/admin/components'), 'admin');

        // Enquiry forms: a few attempts a minute and a sensible hourly ceiling per connection.
        RateLimiter::for('enquiry', function (Request $request) {
            $back = fn () => back()->withInput($request->except('_token'))->with('enquiry_limited', true);

            return [
                Limit::perMinute(5)->by('minute|'.$request->ip())->response($back),
                Limit::perHour(30)->by('hour|'.$request->ip())->response($back),
            ];
        });

        // The "Coach Tours" menu links to a few packages chosen in config/site.php.
        View::composer('components.site.header', function ($view) {
            $slugs = config('site.menu_packages');
            $view->with('menuPackages', Package::published()->whereIn('slug', $slugs)->get(['id', 'title', 'slug'])
                ->sortBy(fn (Package $package) => array_search($package->slug, $slugs)));
        });
    }
}
