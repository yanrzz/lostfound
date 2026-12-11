<?php

namespace App\Providers;

use App\Models\User;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Otorisasi (SRS 5.3): hanya admin yang boleh mengelola laporan.
        Gate::define('kelola-laporan', fn (User $user) => $user->isAdmin());
    }
}
