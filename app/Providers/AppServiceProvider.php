<?php

namespace App\Providers;

use App\Models\Brand;
use App\Models\DeviceCategory;
use App\Services\UserNotificationService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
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
        View::composer('layouts.public', function ($view): void {
            if (! Schema::hasTable('device_categories') || ! Schema::hasTable('brands') || ! Schema::hasTable('devices')) {
                $view->with('navCategories', collect());

                return;
            }

            $categories = DeviceCategory::where('is_active', true)
                ->orderBy('id')
                ->get();

            foreach ($categories as $cat) {
                $cat->setRelation(
                    'navBrands',
                    Brand::where('is_active', true)
                        ->whereHas('devices', fn ($q) => $q->where('device_category_id', $cat->id)->where('is_active', true))
                        ->orderBy('name')
                        ->take(8)
                        ->get()
                );
            }

            $view->with('navCategories', $categories);
        });

        View::composer(['layouts.public', 'layouts.admin'], function ($view): void {
            if (! Auth::check()) {
                $view->with('authNotificationsPayload', ['items' => [], 'unread_count' => 0]);
                $view->with('authUnreadNotificationsCount', 0);

                return;
            }

            $payload = UserNotificationService::payloadForUser(Auth::user());
            $view->with('authNotificationsPayload', $payload);
            $view->with('authUnreadNotificationsCount', $payload['unread_count']);
        });
    }
}
