<?php

namespace App\Providers;

use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;


// whenever any view is rendered, this provider will inject the 'permissions' variable into all views
class PermissionServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap services.
     */
    public function boot()
    {
        View::composer('*', function ($view) {

            $admin = auth()->guard('admin')->user();
            $permissions = collect();

            if ($admin && $admin->role) {
                $permissions = $admin->role->permissions->keyBy(function ($item) {
                    return strtolower($item->module_name);
                });
            }

            $view->with('permissions', $permissions);
        });
    }
}
