<?php
// app/Console/Commands/SendMotivationalMessages.php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;
use App\Services\NotificationService;
use Illuminate\Support\Facades\Log;

class SendMotivationalMessages extends Command
{
    protected $signature = 'notifications:motivational';
    protected $description = 'Enviar mensajes motivacionales y educativos diarios';

    private $notificationService;

    public function __construct(NotificationService $notificationService)
    {
        parent::__construct();
        $this->notificationService = $notificationService;
    }

    public function handle()
    {
        Log::info('🎬 INICIANDO COMANDO MOTIVACIONAL: ' . now()->toDateTimeString());

        $this->info('💪 Enviando mensajes motivacionales...');

        // Obtener todos los usuarios activos con dispositivos
        $users = User::whereHas('deviceTokens', function ($query) {
            $query->where('is_active', true);
        })->get();

        $this->info("👥 Usuarios encontrados: {$users->count()}");

        $sent = 0;
        $failed = 0;

        foreach ($users as $user) {
            try {
                // Obtener player IDs
                $playerIds = $this->notificationService->getUserPlayerIds($user);

                if (empty($playerIds)) {
                    $this->warn("⚠️ Usuario {$user->name} no tiene dispositivos activos");
                    continue;
                }

                $this->info("📱 Usuario {$user->name} tiene " . count($playerIds) . " dispositivo(s)");

                // Alternar entre motivacional y educativo
                $dayOfMonth = now()->day;

                if ($dayOfMonth % 2 == 0) {
                    $message = $this->getMotivationalMessage($user);
                } else {
                    $message = $this->getEducationalTip();
                }

                // 🔥 ENVIAR DIRECTAMENTE
                $response = $this->notificationService->sendNotification(
                    $playerIds,
                    $message['message'],
                    $message['title'],
                    ['screen' => $dayOfMonth % 2 == 0 ? 'dashboard' : 'education']
                );

                $this->info("✅ Notificación enviada a {$user->name}");
                $this->info("   Título: {$message['title']}");

                Log::info('Notificación motivacional enviada', [
                    'user_id' => $user->id,
                    'player_ids' => $playerIds,
                    'response' => $response
                ]);

                $sent++;

            } catch (\Exception $e) {
                $this->error("❌ Error con usuario {$user->id}: {$e->getMessage()}");
                Log::error('Error enviando mensaje motivacional', [
                    'user_id' => $user->id,
                    'error' => $e->getMessage()
                ]);
                $failed++;
            }
        }

        $this->info("\n🎉 Resumen:");
        $this->info("   ✅ Enviados: {$sent}");
        $this->info("   ❌ Fallidos: {$failed}");

        return 0;
    }

    private function getMotivationalMessage(User $user)
    {
        $stats = $this->getUserStats($user);

        $messages = [
            [
                'condition' => $stats['savings_rate'] > 20,
                'title' => '💪 ¡Excelente trabajo!',
                'message' => "Estás ahorrando {$stats['savings_rate']}% de tus ingresos. ¡Sigue así!"
            ],
            [
                'condition' => $stats['goals_completed'] > 0,
                'title' => '🎉 ¡Felicidades!',
                'message' => "Has completado {$stats['goals_completed']} metas. ¡Tu disciplina vale la pena!"
            ],
            [
                'condition' => $stats['goals_completed'] >= 3,
                'title' => '🏆 ¡Eres imparable!',
                'message' => "Ya completaste {$stats['goals_completed']} metas. ¡Eres un ejemplo de constancia!"
            ],
            [
                'condition' => true, // Default
                'title' => '💚 Sigue adelante',
                'message' => 'Cada pequeño paso cuenta. ¡Hoy es un buen día para ahorrar!'
            ],
        ];

        return collect($messages)->first(fn($msg) => $msg['condition']);
    }

    private function getEducationalTip()
    {
        $tips = [
            // Ahorro y gastos (10 consejos)
            [
                'title' => '📊 Controla tus gastos',
                'message' => 'Revisa tus gastos diarios; los pequeños gastos constantes afectan más de lo que crees.'
            ],
            [
                'title' => '💰 Regla del 50/30/20',
                'message' => 'Destina 50% a necesidades, 30% a gustos y 20% a ahorro. Es un buen punto de partida.'
            ],
            [
                'title' => '🐷 Ahorra primero',
                'message' => 'Cuando recibas tu salario, separa tus ahorros antes de gastar en cualquier otra cosa.'
            ],
            [
                'title' => '📉 Reduce gastos hormiga',
                'message' => 'Esos cafés diarios pueden sumar $500 al mes. Pequeños cambios hacen gran diferencia.'
            ],
            [
                'title' => '🔍 Revisa suscripciones',
                'message' => 'Cancela servicios que no uses. Muchas veces pagamos por apps que olvidamos.'
            ],
            [
                'title' => '💡 Compara antes de comprar',
                'message' => 'Compara precios en diferentes tiendas. Los pequeños ahorros suman con el tiempo.'
            ],
            [
                'title' => '⏳ Espera 24 horas',
                'message' => 'Si dudas en comprar algo, espera 24 horas. Muchas veces ya no lo quieres después.'
            ],
            [
                'title' => '🛒 Lista de compras',
                'message' => 'Siempre compra con lista. Evita las compras impulsivas que aumentan tu gasto.'
            ],
            [
                'title' => '📱 Apps de cashback',
                'message' => 'Usa aplicaciones que te devuelvan dinero por tus compras habituales.'
            ],
            [
                'title' => '🍳 Cocina en casa',
                'message' => 'Comer fuera 3 veces por semana puede costar $2,000 al mes. Cocinar ahorra mucho.'
            ],

            // Tarjetas e inversión (7 consejos)
            [
                'title' => '💳 Tarjeta inteligente',
                'message' => 'Paga tu tarjeta de crédito completa cada mes para evitar intereses del 40-60% anual.'
            ],
            [
                'title' => '📈 Invierte cuanto antes',
                'message' => 'El interés compuesto funciona mejor cuanto más tiempo mantienes tu inversión.'
            ],
            [
                'title' => '🔐 Seguridad primero',
                'message' => 'Usa contraseñas seguras y activa la autenticación de dos factores en tus apps bancarias.'
            ],
            [
                'title' => '🌱 Inversión a largo plazo',
                'message' => 'Evita vender tus inversiones por miedo a caídas temporales. Piensa en años, no en días.'
            ],
            [
                'title' => '📊 Diversifica',
                'message' => 'No pongas todo tu dinero en un solo lugar. Diversificar reduce riesgos.'
            ],
            [
                'title' => '💼 Múltiples ingresos',
                'message' => 'No dependas solo de una fuente de ingresos. Busca alternativas: freelance, ventas, etc.'
            ],
            [
                'title' => '🎁 Ahorra tus extras',
                'message' => 'Guarda al menos 50% de bonos, aguinaldo o ingresos adicionales. Tu futuro lo agradecerá.'
            ],

            // Metas y planificación (6 consejos)
            [
                'title' => '🎯 Metas claras',
                'message' => 'Define metas financieras específicas con fecha límite. "Ahorrar" no es una meta, "$10,000 en 6 meses" sí.'
            ],
            [
                'title' => '📅 Presupuesto mensual',
                'message' => 'Haz un presupuesto al inicio de mes y revísalo cada semana para ajustar si es necesario.'
            ],
            [
                'title' => '🛡️ Fondo de emergencia',
                'message' => 'Tu prioridad #1 debe ser tener 3-6 meses de gastos guardados para emergencias.'
            ],
            [
                'title' => '📆 Revisa tu progreso',
                'message' => 'Evalúa tu avance financiero cada 30 días para mantener el rumbo y hacer ajustes.'
            ],
            [
                'title' => '🏡 No te compares',
                'message' => 'Evita compararte financieramente con otros. Cada persona tiene su propio ritmo y circunstancias.'
            ],
            [
                'title' => '🚀 Paciencia financiera',
                'message' => 'La riqueza se construye con constancia, no con velocidad. Pequeños pasos diarios suman.'
            ],

            // Educación y mindset (7 consejos)
            [
                'title' => '📚 Aprende cada día',
                'message' => 'Lee al menos un libro al año sobre finanzas personales. El conocimiento es tu mejor inversión.'
            ],
            [
                'title' => '🧠 Psicología financiera',
                'message' => 'Evita comprar cuando estés triste, cansado o estresado. Las emociones llevan a malas decisiones.'
            ],
            [
                'title' => '🛡️ Protege tus datos',
                'message' => 'Nunca compartas claves bancarias, códigos OTP o datos de tarjetas por mensaje o llamada.'
            ],
            [
                'title' => '🚫 Evita deudas malas',
                'message' => 'Las deudas para cosas que pierden valor rápidamente (ropa, fiestas) afectan tu futuro.'
            ],
            [
                'title' => '🧘‍♂️ Gasta menos que ganas',
                'message' => 'La regla más simple y poderosa: siempre gasta menos de lo que ganas. Siempre.'
            ],
            [
                'title' => '🍼 Piensa en el futuro',
                'message' => 'Ahorra para tu retiro desde joven. Tu yo del futuro te lo agradecerá enormemente.'
            ],
            [
                'title' => '🚶‍♂️ Avance constante',
                'message' => 'La clave para mejorar tus finanzas es avanzar un poco cada día. La consistencia vence al talento.'
            ],
        ];

        return $tips[array_rand($tips)];
    }

    private function getUserStats(User $user)
    {
        $goalsCompleted = $user->detailedGoals()
            ->where('status', 'completed')
            ->count();

        return [
            'savings_rate' => 0,
            'goals_completed' => $goalsCompleted,
            'consecutive_days' => 0,
        ];
    }
}
