<?php
// app/Console/Kernel.php

namespace App\Console;

use App\Console\Commands\ProcessNotifications;
use App\Console\Commands\SendSavingsReminders;
use App\Console\Commands\SendMotivationalMessages;
use App\Console\Commands\ResetMonthlyBudgets;
use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;
use Illuminate\Support\Facades\Log;

class Kernel extends ConsoleKernel
{
    protected $commands = [
        ProcessNotifications::class,
        SendSavingsReminders::class,
        SendMotivationalMessages::class,
        ResetMonthlyBudgets::class,
    ];

    protected function schedule(Schedule $schedule)
    {
        // Procesar notificaciones pendientes cada 5 minutos
        $schedule->command('notifications:process')
            ->everyFiveMinutes()
            ->withoutOverlapping()
            ->before(function () {
                Log::info('🚀 Iniciando comando: notifications:process - ' . now()->toDateTimeString());
            })
            ->after(function () {
                Log::info('✅ Finalizado comando: notifications:process - ' . now()->toDateTimeString());
            })
            ->onSuccess(function () {
                Log::info('🎉 Comando notifications:process ejecutado con éxito');
            })
            ->onFailure(function () {
                Log::error('❌ Error en comando notifications:process');
            });

        // Recordatorios de ahorro: Cada 2 días a las 9 AM
        $schedule->command('notifications:savings-reminders')
            ->dailyAt('9:00')
            ->when(function () {
                $shouldRun = now()->dayOfYear % 2 != 0;
                Log::info('📅 Verificando ejecución de savings-reminders: día ' . now()->dayOfYear .
                    ', debería ejecutarse: ' . ($shouldRun ? 'SÍ' : 'NO'));
                return $shouldRun;
            })
            ->timezone('Europe/Madrid')
            ->before(function () {
                Log::info('🚀 Iniciando comando: notifications:savings-reminders - ' . now()->toDateTimeString());
                Log::info('📍 Zona horaria: Europe/Madrid, Hora actual: ' . now('Europe/Madrid')->toDateTimeString());
            })
            ->after(function () {
                Log::info('✅ Finalizado comando: notifications:savings-reminders - ' . now()->toDateTimeString());
            })
            ->onSuccess(function () {
                Log::info('🎉 Comando notifications:savings-reminders ejecutado con éxito');
            })
            ->onFailure(function () {
                Log::error('❌ Error en comando notifications:savings-reminders');
            });

        // Mensajes motivacionales: Diario a las 9 AM
        $schedule->command('notifications:motivational')
            ->dailyAt('9:00')
            ->timezone('Europe/Madrid')
            ->before(function () {
                Log::info('🚀 Iniciando comando: notifications:motivational - ' . now()->toDateTimeString());
                Log::info('📍 Zona horaria: Europe/Madrid, Hora actual: ' . now('Europe/Madrid')->toDateTimeString());
            })
            ->after(function () {
                Log::info('✅ Finalizado comando: notifications:motivational - ' . now()->toDateTimeString());
            })
            ->onSuccess(function () {
                Log::info('🎉 Comando notifications:motivational ejecutado con éxito');
            })
            ->onFailure(function () {
                Log::error('❌ Error en comando notifications:motivational');
            });

        // Reiniciar presupuestos el primer día de cada mes a las 00:01
        $schedule->command('budgets:reset-monthly')
            ->dailyAt('00:01') // Se ejecuta diario, pero solo procesa usuarios que correspondan
            ->timezone('Europe/Madrid')
            ->before(function () {
                Log::info('🚀 Iniciando comando: budgets:reset-monthly - ' . now()->toDateTimeString());
                Log::info('📍 Mes actual: ' . now()->format('F Y'));
                Log::info('📍 Zona horaria: Europe/Madrid, Hora actual: ' . now('Europe/Madrid')->toDateTimeString());
            })
            ->after(function () {
                Log::info('✅ Finalizado comando: budgets:reset-monthly - ' . now()->toDateTimeString());
            })
            ->onSuccess(function () {
                Log::info('🎉 Comando budgets:reset-monthly ejecutado con éxito');
                Log::info('📊 Presupuestos reiniciados para el mes: ' . now()->format('F Y'));
            })
            ->onFailure(function () {
                Log::error('❌ Error en comando budgets:reset-monthly para el mes: ' . now()->format('F Y'));
            });

        // Comando adicional para verificar el estado del scheduler
        $schedule->call(function () {
            Log::info('🕒 Verificación del scheduler - ' . now()->toDateTimeString());
            Log::info('📍 Zona horaria del sistema: ' . date_default_timezone_get());
            Log::info('📍 Zona horaria de Laravel: ' . config('app.timezone'));
            Log::info('📍 Zona horaria Europa/Madrid: ' . now('Europe/Madrid')->toDateTimeString());
        })->everySixHours();
    }

    protected function commands(): void
    {
        $this->load(__DIR__.'/Commands');
        require base_path('routes/console.php');
    }
}
