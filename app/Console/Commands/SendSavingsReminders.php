<?php
// app/Console/Commands/SendSavingsReminders.php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;
use App\Models\Goal;
use App\Services\NotificationService;

class SendSavingsReminders extends Command
{
    protected $signature = 'notifications:savings-reminders';
    protected $description = 'Enviar recordatorios de ahorro semanales';

    private $notificationService;

    public function __construct(NotificationService $notificationService)
    {
        parent::__construct();
        $this->notificationService = $notificationService;
    }

    public function handle()
    {
        $this->info('📅 Enviando recordatorios de ahorro...');

        // Obtener usuarios con metas activas
        $users = User::whereHas('detailedGoals', function ($query) {
            $query->where('status', 'active')
                  ->where('progress_percentage', '<', 100);
        })->get();

        $sent = 0;

        foreach ($users as $user) {
            try {
                // Obtener meta con mayor prioridad
                $topGoal = $user->detailedGoals()
                    ->where('status', 'active')
                    ->where('progress_percentage', '<', 100)
                    ->orderByRaw("CASE priority WHEN 'high' THEN 1 WHEN 'medium' THEN 2 ELSE 3 END")
                    ->first();

                if (!$topGoal) continue;

                // Calcular cuánto falta
                $remaining = $topGoal->target_amount - $topGoal->current_amount;
                
                // Sugerir aporte (10% del faltante o mínimo $50)
                $suggestedAmount = max(50, $remaining * 0.10);
                
                // Programar notificación
                $this->notificationService->scheduleSavingsReminder($user, [
                    'suggested_amount' => $suggestedAmount,
                    'goal_id' => $topGoal->id,
                    'goal_name' => $topGoal->title,
                ]);

                $sent++;
                $this->info("✅ Recordatorio enviado a {$user->name}");

            } catch (\Exception $e) {
                $this->error("❌ Error con usuario {$user->id}: {$e->getMessage()}");
            }
        }

        $this->info("🎉 Total enviados: {$sent}");
        return 0;
    }
}