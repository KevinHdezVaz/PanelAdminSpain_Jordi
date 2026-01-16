<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Budget;
use App\Models\User;
use Carbon\Carbon;

class ResetMonthlyBudgets extends Command
{
    protected $signature = 'budgets:reset-monthly';
    protected $description = 'Crear presupuestos del nuevo mes basado en la fecha de creación de cada usuario';

    public function handle()
    {
        $this->info('🔄 Iniciando reinicio de presupuestos mensuales...');

        $today = Carbon::now();
        $currentDay = $today->day;

        $this->info("📅 Día actual: {$currentDay}");
        $this->info("📅 Fecha: {$today->format('Y-m-d')}");

        // Obtener usuarios cuyo presupuesto debe renovarse HOY
        $users = User::whereHas('budgets', function($query) use ($currentDay) {
            $query->whereRaw('DAY(created_at) = ?', [$currentDay]);
        })->get();

        $this->info("👥 Usuarios a procesar: {$users->count()}");

        $created = 0;
        $skipped = 0;

        foreach ($users as $user) {
            // Obtener el presupuesto más reciente
            $latestBudget = Budget::where('user_id', $user->id)
                ->orderBy('created_at', 'desc')
                ->with('categories')
                ->first();

            if (!$latestBudget) {
                $this->warn("⚠️  Usuario {$user->name} no tiene presupuesto");
                $skipped++;
                continue;
            }

            // Verificar si ya se renovó este mes
            $budgetAge = $latestBudget->created_at->diffInDays($today);

            if ($budgetAge < 28) { // Evitar renovaciones múltiples
                $this->warn("⚠️  Usuario {$user->name} renovó hace {$budgetAge} días");
                $skipped++;
                continue;
            }

            // Crear nuevo presupuesto
            $newBudget = Budget::create([
                'user_id' => $user->id,
                'total_income' => $latestBudget->total_income,
                'month' => $today->format('Y-m'),
                'currency' => $latestBudget->currency,
            ]);

            // Copiar categorías con spent_amount en 0
            foreach ($latestBudget->categories as $oldCategory) {
                $newBudget->categories()->create([
                    'name' => $oldCategory->name,
                    'target_amount' => $oldCategory->target_amount,
                    'spent_amount' => 0,
                    'icon' => $oldCategory->icon,
                    'color' => $oldCategory->color,
                ]);
            }

            $this->info("✅ Presupuesto renovado para {$user->name} ({$user->email})");
            $created++;
        }

        $this->info("\n🎉 Proceso completado:");
        $this->info("   ✅ Creados: $created");
        $this->info("   ⏭️  Omitidos: $skipped");

        return 0;
    }
}
