<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use Illuminate\Auth\Events\Registered;
use App\Listeners\GenerateUserQr;
use Illuminate\Support\Facades\Event;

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
        // Add resources/ to view search paths so views placed in
        // resources/admin/, resources/unit_head/, etc. are discoverable
        // via dot notation like view('admin.admin_dashboard')
        View::addLocation(resource_path());

        // Listen for registered users and generate QR codes for them
        Event::listen(Registered::class, [GenerateUserQr::class, 'handle']);
    }
}
