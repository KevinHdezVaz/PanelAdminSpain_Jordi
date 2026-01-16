<?php
// app/Observers/BudgetObserver.php

namespace App\Observers;

use App\Models\Budget;
use App\Models\AnalyticsEvent;

class BudgetObserver
{
    public function created(Budget $budget)
    {
        AnalyticsEvent::create([
            'user_id' => $budget->user_id,
            'event_type' => 'budget_created',
            'event_data' => [
                'budget_id' => $budget->id,
                'total_income' => $budget->total_income,
                'month' => $budget->month,
                'currency' => $budget->currency,
            ],
            'platform' => request()->header('X-Platform', 'web'),
            'created_at' => now(),
        ]);
    }
}
