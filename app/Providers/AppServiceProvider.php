<?php

namespace App\Providers;

use App\Models\Package;
use App\Models\TourType;
use App\Support\Site;
use Illuminate\Database\Eloquent\Model;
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

        // The "Coach Tours" menu lists a few featured coach packages.
        View::composer('components.site.header', function ($view) {
            $view->with('menuPackages', Package::published()
                ->whereHas('tourType', fn ($q) => $q->where('slug', 'coach-tours'))
                ->where('is_featured', true)->orderBy('sort_order')->limit(5)->get(['id', 'title', 'slug']));
        });

        View::composer('components.enquiry-form', function ($view) {
            static $types;
            $view->with('tourTypes', $types ??= TourType::orderBy('sort_order')->pluck('name'));
        });
    }
}
