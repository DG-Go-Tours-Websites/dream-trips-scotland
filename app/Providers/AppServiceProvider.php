<?php

namespace App\Providers;

use App\Models\Media;
use App\Models\Package;
use App\Services\PageSections;
use App\Support\Audit\ActivityRecorder;
use App\Support\Site;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->scoped(Site::class);
        $this->app->singleton(ActivityRecorder::class);
    }

    public function boot(): void
    {
        // Fail loudly during development on lazy loading (N+1 queries).
        Model::preventLazyLoading(! $this->app->isProduction());

        // Admin History: every model change made in a signed-in admin request (see RecordAdminActivity).
        foreach (['creating', 'updating', 'deleting'] as $action) {
            Event::listen("eloquent.{$action}: *", function (string $event, array $models) {
                app(ActivityRecorder::class)->capture($models[0]);
            });
        }
        foreach (['created', 'updated', 'deleted'] as $action) {
            Event::listen("eloquent.{$action}: *", fn (string $event, array $models) => app(ActivityRecorder::class)->record($action, $models[0]));
        }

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

        // The two mega menus come from the "menu" block on the Shared blocks page (edited in the admin).
        View::composer('components.site.header', function ($view) {
            $menu = app(PageSections::class)->content('shared.menu') ?? [];
            $listed = collect($menu['coach']['packages'] ?? []);
            $slugs = $listed->pluck('slug')->filter()->all();
            $packages = Package::published()->whereIn('slug', $slugs)->get(['title', 'slug'])->keyBy('slug');
            $images = collect($menu)->dot()->filter(fn ($value, $key) => str_ends_with($key, '.image') && $value)->values();

            $view->with([
                'menu' => $menu,
                'menuImages' => Media::findMany($images)->keyBy('id'),
                // Unknown or unpublished packages are skipped; a blank label shows the package title.
                'menuPackages' => $listed->filter(fn ($entry) => $packages->has($entry['slug'] ?? ''))
                    ->map(fn ($entry) => ['slug' => $entry['slug'], 'label' => filled($entry['label'] ?? null) ? $entry['label'] : $packages[$entry['slug']]->title])
                    ->values(),
            ]);
        });
    }
}
