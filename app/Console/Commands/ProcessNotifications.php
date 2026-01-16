<?php
// app/Console/Commands/ProcessNotifications.php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\NotificationEvent;
use App\Services\NotificationService;
use Illuminate\Support\Facades\Log;

class ProcessNotifications extends Command
{
    protected $signature = 'notifications:process';
    protected $description = 'Procesar notificaciones programadas de Finara';

    private $notificationService;

    public function __construct(NotificationService $notificationService)
    {
        parent::__construct();
        $this->notificationService = $notificationService;
    }

    public function handle()
    {
        $this->info('🔔 Iniciando proceso de notificaciones Finara...');

        Log::info('Procesando notificaciones', [
            'current_time' => now(),
            'checking_until' => now()
        ]);

        // Obtener notificaciones pendientes
        $pendingNotifications = NotificationEvent::where('is_sent', false)
            ->where('scheduled_at', '<=', now())
            ->with('user')
            ->get();

        $this->info("📊 Notificaciones pendientes: {$pendingNotifications->count()}");

        if ($pendingNotifications->isEmpty()) {
            $this->info('✅ No hay notificaciones pendientes.');
            return 0;
        }

        $sent = 0;
        $failed = 0;

        foreach ($pendingNotifications as $notification) {
            $this->info("📤 Procesando notificación ID: {$notification->id} - Tipo: {$notification->type}");

            if (!$notification->user) {
                $this->error("❌ Usuario no encontrado para notificación ID: {$notification->id}");
                $failed++;
                continue;
            }

            // Obtener player IDs del usuario
            $playerIds = $this->notificationService->getUserPlayerIds($notification->user);

            if (empty($playerIds)) {
                $this->warn("⚠️ No hay dispositivos registrados para usuario ID: {$notification->user->id}");
                $notification->update(['is_sent' => true, 'sent_at' => now()]);
                continue;
            }

             $this->info("📱 Enviando a " . count($playerIds) . " dispositivo(s)");
            try {
                // Enviar notificación
                $response = $this->notificationService->sendNotification(
                    $playerIds,
                    $notification->message,
                    $notification->title,
                    $notification->data ?? []
                );

                // Marcar como enviada
                $notification->update([
                    'is_sent' => true,
                    'sent_at' => now()
                ]);

                $this->info("✅ Notificación enviada exitosamente");
                $sent++;

            } catch (\Exception $e) {
                $this->error("❌ Error: {$e->getMessage()}");
                Log::error('Error procesando notificación', [
                    'notification_id' => $notification->id,
                    'error' => $e->getMessage(),
                    'trace' => $e->getTraceAsString()
                ]);
                $failed++;
            }
        }

        $this->info("🎉 Proceso completado: {$sent} enviadas, {$failed} fallidas");
        return 0;
    }
}
