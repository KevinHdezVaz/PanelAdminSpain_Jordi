<?php
// app/Providers/AppServiceProvider.php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Services\FirebaseService;
// ✅ AGREGAR estos imports
use App\Models\Transaction;
use App\Models\Goal;
use App\Models\Budget;
use App\Observers\TransactionObserver;
use App\Observers\GoalObserver;
use App\Observers\BudgetObserver;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // Tu código existente NO SE TOCA
        $this->app->singleton(FirebaseService::class, function ($app) {
            return new FirebaseService();
        });

    }

    public function boot(): void
    {
        // ✅ AGREGAR estas 3 líneas al final del método boot
     }
}
