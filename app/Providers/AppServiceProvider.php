<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Inject $sidebarStats ke semua view yang extend layouts.app
        View::composer('layouts.app', \App\Http\View\Composers\SidebarComposer::class);
    }
}
