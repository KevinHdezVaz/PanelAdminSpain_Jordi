<?php
// app/Observers/GoalObserver.php

namespace App\Observers;

use App\Models\Goal;
use App\Models\AnalyticsEvent;

class GoalObserver
{
    public function created(Goal $goal)
    {
        AnalyticsEvent::create([
            'user_id' => $goal->user_id,
            'event_type' => 'goal_created',
            'event_data' => [
                'goal_id' => $goal->id,
                'category' => $goal->category,
                'target_amount' => $goal->target_amount,
                'deadline' => $goal->deadline?->format('Y-m-d'),
                'priority' => $goal->priority,
            ],
            'platform' => request()->header('X-Platform', 'web'),
            'created_at' => now(),
        ]);
    }

    public function updated(Goal $goal)
    {
        // Si la meta se completó
        if ($goal->isDirty('status') && $goal->status === 'completed') {
            AnalyticsEvent::create([
                'user_id' => $goal->user_id,
                'event_type' => 'goal_completed',
                'event_data' => [
                    'goal_id' => $goal->id,
                    'category' => $goal->category,
                    'target_amount' => $goal->target_amount,
                    'final_amount' => $goal->current_amount,
                    'days_taken' => $goal->created_at->diffInDays($goal->completed_at),
                    'completed_early' => $goal->deadline && $goal->completed_at->lessThan($goal->deadline),
                ],
                'platform' => request()->header('X-Platform', 'web'),
                'created_at' => now(),
            ]);
        }
    }
}
