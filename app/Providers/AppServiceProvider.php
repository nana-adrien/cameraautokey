<?php

namespace App\Providers;

use App\Models\Appointment;
use App\Models\Brand;
use App\Models\ContactMessage;
use App\Models\JobApplication;
use App\Models\Order;
use App\Models\Service;
use App\Models\Setting;
use App\Models\User;
use App\Support\Garage;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Carbon::setLocale(config('app.locale'));
        Paginator::defaultView('partials.pagination');

        // Paramètres et utilisateurs : réservés au rôle « administrateur ».
        Gate::define('manage-configuration', fn (User $user): bool => $user->isAdministrator());

        View::composer('layouts.site', function ($view) {
            $view->with([
                'settings' => Setting::translated_values(),
                'navServices' => Service::active()->get(['title', 'title_en', 'slug']),
                'navBrands' => Brand::active()->get(['name', 'slug', 'category'])->groupBy('category'),
            ]);
        });

        View::composer('layouts.admin', function ($view) {
            $view->with([
                'pendingOrders' => Order::where('status', 'pending')->count(),
                'pendingAppointments' => Appointment::where('status', 'pending')->count(),
                'unreadMessages' => ContactMessage::whereNull('read_at')->count(),
                'newApplications' => JobApplication::whereNull('read_at')->count(),
            ]);
        });

        View::composer(['pages.*', 'errors::404'], fn ($view) => $view->with('settings', Setting::translated_values()));

        View::composer(['layouts.site', 'pages.garage.*'], fn ($view) => $view->with([
            'settings' => Setting::translated_values(),
            'garageServices' => Garage::services(),
        ]));
    }
}
