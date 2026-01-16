<?php
// app/Observers/TransactionObserver.php

namespace App\Observers;

use App\Models\Transaction;
use App\Models\AnalyticsEvent;

class TransactionObserver
{
    public function created(Transaction $transaction)
    {
        // Cada vez que se crea una transacción, se trackea automáticamente
        AnalyticsEvent::create([
            'user_id' => $transaction->user_id,
            'event_type' => 'transaction',
            'event_data' => [
                'transaction_id' => $transaction->id,
                'amount' => $transaction->amount,
                'type' => $transaction->type,
                'category_id' => $transaction->budget_category_id,
                'category_name' => $transaction->category?->name,
                'description' => $transaction->description,
                'date' => $transaction->transaction_date->format('Y-m-d'),
            ],
            'platform' => request()->header('X-Platform', 'web'),
            'created_at' => now(),
        ]);
    }
}
