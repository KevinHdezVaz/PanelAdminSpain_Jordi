<?php
// app/Services/NotificationService.php

namespace App\Services;

use App\Models\NotificationEvent;
use App\Models\DeviceToken;
use App\Models\User;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class NotificationService
{
    private $oneSignalAppId;
    private $oneSignalRestApiKey;

    public function __construct()
    {
        $this->oneSignalAppId = config('services.onesignal.app_id');
        $this->oneSignalRestApiKey = config('services.onesignal.rest_api_key');
    }

    /**
     * Enviar notificación a través de OneSignal
     */



    public function sendNotification(array $playerIds, string $message, string $title, array $data = [])
    {
        if (empty($playerIds)) {
            Log::warning('No hay player IDs para enviar notificación');
            return null;
        }

        try {
            $response = Http::withHeaders([
                'Authorization' => 'Basic ' . $this->oneSignalRestApiKey,
                'Content-Type' => 'application/json',
            ])->post('https://onesignal.com/api/v1/notifications', [
                'app_id' => $this->oneSignalAppId,
                'include_player_ids' => $playerIds,
                'headings' => ['en' => $title],
                'contents' => ['en' => $message],
                'data' => $data,
                // ❌ ELIMINAR ESTA LÍNEA:
                // 'android_channel_id' => 'finara_notifications',
            ]);

            Log::info('Notificación enviada', [
                'player_ids' => $playerIds,
                'response' => $response->json()
            ]);

            return $response->json();
        } catch (\Exception $e) {
            Log::error('Error enviando notificación OneSignal', [
                'error' => $e->getMessage(),
                'player_ids' => $playerIds
            ]);
            throw $e;
        }
    }

    /**
     * Programar notificación de gasto inusual
     */
    public function scheduleUnusualSpendingAlert(User $user, array $transactionData)
    {
        $amount = $transactionData['amount'];
        $category = $transactionData['category'];

        return NotificationEvent::create([
            'user_id' => $user->id,
            'type' => 'unusual_spending',
            'title' => '💰 Gasto Inusual Detectado',
            'message' => "Se detectó un gasto de \${$amount} en {$category}, mayor a tu promedio habitual.",
            'data' => [
                'transaction_id' => $transactionData['id'],
                'amount' => $amount,
                'category' => $category,
                'screen' => 'transaction_detail'
            ],
            'scheduled_at' => now(),
        ]);
    }

    /**
     * Programar recordatorio de ahorro
     */
    public function scheduleSavingsReminder(User $user, array $savingsData)
    {
        $amount = $savingsData['suggested_amount'];
        $goal = $savingsData['goal_name'] ?? 'tu meta';

        return NotificationEvent::create([
            'user_id' => $user->id,
            'type' => 'savings_reminder',
            'title' => '🎯 Recordatorio de Ahorro',
            'message' => "¡Es momento de ahorrar! Considera guardar \${$amount} para {$goal}.",
            'data' => [
                'suggested_amount' => $amount,
                'goal_id' => $savingsData['goal_id'] ?? null,
                'screen' => 'savings_goals'
            ],
            'scheduled_at' => $savingsData['scheduled_at'] ?? now()->addDay(),
        ]);
    }

  public function scheduleMotivationalMessage(User $user, array $data)
{
    return NotificationEvent::create([
        'user_id' => $user->id,
        'type' => 'motivational_message',
        'title' => $data['title'],
        'message' => $data['message'],
        'data' => [
            'screen' => 'dashboard'
        ],
        'scheduled_at' => now(),
    ]);
}


   public function scheduleEducationalTip(User $user, array $data)
{
    return NotificationEvent::create([
        'user_id' => $user->id,
        'type' => 'educational_tip',
        'title' => $data['title'],
        'message' => $data['message'],
        'data' => [
            'screen' => 'education'
        ],
        'scheduled_at' => now(),
    ]);
}

    /**
     * Obtener player IDs de un usuario
     */
    public function getUserPlayerIds(User $user): array
    {
        return DeviceToken::where('user_id', $user->id)
            ->where('is_active', true)
            ->pluck('player_id')
            ->toArray();
    }
}
