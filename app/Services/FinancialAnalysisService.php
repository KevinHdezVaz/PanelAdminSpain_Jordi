<?php

namespace App\Services;

use App\Models\BankTransaction;
use App\Models\Budget;
use App\Models\BankAccount;
use App\Models\UserGoal;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class FinancialAnalysisService
{
    /**
     * Generar diagnóstico financiero completo del usuario
     */
    public function generateDiagnosis(int $userId): array
    {
        Log::info("🔍 Generando diagnóstico para usuario: {$userId}");

        // 1. Calcular ingresos promedio
        $averageIncome = $this->calculateAverageIncome($userId);

        // 2. Detectar gastos fijos
        $fixedExpenses = $this->detectFixedExpenses($userId);

        // 3. Calcular gastos variables
        $variableExpenses = $this->calculateVariableExpenses($userId);

        // 4. Calcular ahorro estimado actual
        $currentSavings = $averageIncome - ($fixedExpenses + $variableExpenses);

        // 5. Calcular potencial adicional de ahorro
        $savingPotential = $this->calculateSavingPotential($userId, $variableExpenses);

        // 6. Análisis de categorías con mayor gasto
        $topSpendingCategories = $this->getTopSpendingCategories($userId);

        // 7. Obtener objetivos del usuario
        $userGoals = UserGoal::where('user_id', $userId)->first();

        // 🔥 NUEVO: Obtener balance total de cuentas activas
        $totalBalance = BankAccount::where('user_id', $userId)
            ->where('is_active', true)
            ->sum('balance');

        Log::info("💰 Balance total en cuentas: {$totalBalance}");

        $diagnosis = [
            'average_income' => round($averageIncome, 2),
            'fixed_expenses' => round($fixedExpenses, 2),
            'variable_expenses' => round($variableExpenses, 2),
            'total_expenses' => round($fixedExpenses + $variableExpenses, 2),
            'current_savings' => round($currentSavings, 2),
            'saving_potential' => round($savingPotential, 2),
            'optimized_savings' => round($currentSavings + $savingPotential, 2),
            'savings_rate' => $averageIncome > 0 ? round(($currentSavings / $averageIncome) * 100, 1) : 0,
            'total_balance' => round($totalBalance, 2),
            'top_spending_categories' => $topSpendingCategories,
            'has_goals' => $userGoals !== null,
            'user_goals' => $userGoals ? $userGoals->goals : [],
            'purchase_details' => $userGoals ? $userGoals->purchase_details : null,
            'currency' => 'EUR',
            'analysis_period' => '3 months',
        ];

        Log::info("✅ Diagnóstico generado exitosamente");

        return $diagnosis;
    }

    /**
     * Calcular ingresos promedio de los últimos 3 meses
     */








    /**
     * Calcular potencial de ahorro adicional
     * Basado en benchmarks y patrones de gasto
     */
    /**
     * Calcular potencial de ahorro adicional
     * Basado en benchmarks y patrones de gasto
     */
    private function calculateSavingPotential(int $userId, float $variableExpenses): float
    {
        $income = $this->calculateAverageIncome($userId);
        $currentSavings = $income - ($this->detectFixedExpenses($userId) + $variableExpenses);

        $potential = 0;

        // 🔥 SI ESTÁ EN DÉFICIT: Calcular cuánto puede recuperar reduciendo gastos variables
        if ($currentSavings < 0) {
            // Puede reducir hasta un 30% de gastos variables
            $potential = $variableExpenses * 0.30;
            Log::info("⚠️ Usuario en déficit. Potencial de reducción: {$potential}");
        } else {
            // 🔥 SI YA AHORRA: Buscar optimización adicional
            // Regla: Gastos variables deberían ser máx 30-35% del ingreso
            $idealVariableExpenses = $income * 0.35;

            if ($variableExpenses > $idealVariableExpenses) {
                $potential = $variableExpenses - $idealVariableExpenses;
            }

            // Analizar categorías con mayor potencial de reducción
            $categories = $this->getTopSpendingCategories($userId);

            foreach ($categories as $category) {
                // Si gasta más del 20% en ocio/entretenimiento, hay potencial
                if (in_array($category['category'], ['entertainment', 'shopping']) && $category['percentage'] > 20) {
                    $potential += $category['amount'] * 0.15; // 15% de reducción posible
                }
            }
        }

        Log::info("📈 Potencial de ahorro calculado: {$potential}");

        return max($potential, 0);
    }
    private function calculateAverageIncome(int $userId): float
    {
        $threeMonthsAgo = Carbon::now()->subMonths(3)->format('Y-m-d');

        Log::info('📊 Buscando ingresos desde: ' . $threeMonthsAgo);

        // Usar ABS() porque los créditos son positivos
        $income = BankTransaction::where('user_id', $userId)
            ->where('transaction_date', '>=', $threeMonthsAgo)
            ->where('type', 'credit')
            ->sum(DB::raw('ABS(amount)')); // Por si hay algún negativo

        $transactionCount = BankTransaction::where('user_id', $userId)
            ->where('transaction_date', '>=', $threeMonthsAgo)
            ->where('type', 'credit')
            ->count();

        Log::info('📊 Transacciones de ingreso: ' . $transactionCount);
        Log::info('💰 Total ingresos: ' . $income);

        $monthlyIncome = $income / 3;
        Log::info("💰 Ingreso promedio calculado: {$monthlyIncome}");

        return $monthlyIncome;
    }

    private function detectFixedExpenses(int $userId): float
    {
        $threeMonthsAgo = Carbon::now()->subMonths(3)->format('Y-m-d');
        $fixedCategories = ['utilities', 'rent', 'subscription', 'insurance', 'loan'];

        $fixedExpenses = BankTransaction::where('user_id', $userId)
            ->where('transaction_date', '>=', $threeMonthsAgo)
            ->where('type', 'debit')
            ->where(function($query) use ($fixedCategories) {
                $query->whereIn('category', $fixedCategories)
                    ->orWhere('description', 'like', '%alquiler%')
                    ->orWhere('description', 'like', '%rent%')
                    ->orWhere('description', 'like', '%netflix%')
                    ->orWhere('description', 'like', '%spotify%')
                    ->orWhere('description', 'like', '%luz%')
                    ->orWhere('description', 'like', '%agua%')
                    ->orWhere('description', 'like', '%internet%')
                    ->orWhere('description', 'like', '%seguro%')
                    ->orWhere('description', 'like', '%insurance%');
            })
            ->sum(DB::raw('ABS(amount)'));

        $monthlyFixed = $fixedExpenses / 3;
        Log::info("🏠 Gastos fijos detectados: {$monthlyFixed}");

        return $monthlyFixed;
    }

    private function calculateVariableExpenses(int $userId): float
    {
        $threeMonthsAgo = Carbon::now()->subMonths(3)->format('Y-m-d');
        $variableCategories = ['food', 'transport', 'shopping', 'entertainment', 'health'];

        $variableExpenses = BankTransaction::where('user_id', $userId)
            ->where('transaction_date', '>=', $threeMonthsAgo)
            ->where('type', 'debit')
            ->whereIn('category', $variableCategories)
            ->sum(DB::raw('ABS(amount)'));

        $monthlyVariable = $variableExpenses / 3;
        Log::info("🛒 Gastos variables calculados: {$monthlyVariable}");

        return $monthlyVariable;
    }

    private function getTopSpendingCategories(int $userId): array
    {
        $threeMonthsAgo = Carbon::now()->subMonths(3)->format('Y-m-d');

        $categories = BankTransaction::where('user_id', $userId)
            ->where('transaction_date', '>=', $threeMonthsAgo)
            ->where('type', 'debit')
            ->whereNotNull('category')
            ->select('category', DB::raw('SUM(ABS(amount)) as total'), DB::raw('COUNT(*) as count'))
            ->groupBy('category')
            ->orderBy('total', 'desc')
            ->limit(5)
            ->get();

        $totalSpending = $categories->sum('total');

        return $categories->map(function($cat) use ($totalSpending) {
            return [
                'category' => $cat->category,
                'name' => $this->getCategoryName($cat->category),
                'amount' => round($cat->total / 3, 2),
                'percentage' => $totalSpending > 0 ? round(($cat->total / $totalSpending) * 100, 1) : 0,
                'transaction_count' => $cat->count,
                'icon' => $this->getCategoryIcon($cat->category),
                'color' => $this->getCategoryColor($cat->category),
            ];
        })->toArray();
    }


    /**
     * Obtener categorías con mayor gasto
     */

    /**
     * Generar propuestas personalizadas según objetivos
     */
    /**
     * Generar propuestas personalizadas según objetivos
     */
    public function generatePersonalizedProposals(int $userId, array $diagnosis): array
    {
        $userGoals = UserGoal::where('user_id', $userId)->first();

        $proposals = [];
        $currentSavings = $diagnosis['current_savings'];
        $optimizedSavings = $diagnosis['optimized_savings'];
        $savingPotential = $diagnosis['saving_potential'];

        // Si no tiene objetivos, devolver propuestas genéricas
        if (!$userGoals || empty($userGoals->goals)) {
            return $this->getDefaultProposals($diagnosis);
        }

        // 🔥 GENERAR 3 OPCIONES POR OBJETIVO (Conservador, Moderado, Agresivo)
        foreach ($userGoals->goals as $goalType) {
            $baseProposals = $this->generateThreeOptionsForGoal($goalType, $diagnosis, $userGoals);
            $proposals = array_merge($proposals, $baseProposals);
        }

        // Siempre agregar fondo de emergencia como recomendación adicional
        if (!in_array('save_more', $userGoals->goals)) {
            $proposals[] = $this->generateEmergencyFundProposal($diagnosis);
        }

        return $proposals;
    }

    /**
     * 🔥 NUEVO: Generar 3 opciones por objetivo (Conservador, Moderado, Agresivo)
     */
    private function generateThreeOptionsForGoal(string $goalType, array $diagnosis, UserGoal $userGoals): array
    {
        $optimizedSavings = $diagnosis['optimized_savings'];
        $proposals = [];

        Log::info("🔄 Procesando objetivo: {$goalType}");

        switch ($goalType) {
            case 'invest':
                // Opción 1: Conservador (30% del ahorro disponible)
                $conservativeAmount = $optimizedSavings * 0.30;
                $proposals[] = [
                    'goal_type' => 'invest_conservative',
                    'title' => 'Plan de Inversión Conservador',
                    'subtitle' => 'Empieza con poco riesgo',
                    'icon' => '📊',
                    'color' => '#3B82F6',
                    'message' => "Invierte " . number_format($conservativeAmount, 0) . " €/mes en fondos de bajo riesgo. Rendimiento estimado: 4-6% anual.", // ✅ CAMBIADO
                    'monthly_amount' => round($conservativeAmount, 2),
                    'projected_annual_return' => round($conservativeAmount * 12 * 0.05, 2),
                    'action' => 'Iniciar inversión conservadora',
                    'benefits' => [
                        'Bajo riesgo',
                        'Liquidez inmediata',
                        'Ideal para principiantes'
                    ]
                ];

                // Opción 2: Moderado (60%)
                $moderateAmount = $optimizedSavings * 0.60;
                $proposals[] = [
                    'goal_type' => 'invest_moderate',
                    'title' => 'Plan de Inversión Moderado',
                    'subtitle' => 'Balance entre riesgo y retorno',
                    'icon' => '📈',
                    'color' => '#8B5CF6',
                    'message' => "Invierte " . number_format($moderateAmount, 0) . " €/mes en fondos mixtos. Rendimiento estimado: 7-9% anual.", // ✅ CAMBIADO
                    'monthly_amount' => round($moderateAmount, 2),
                    'projected_annual_return' => round($moderateAmount * 12 * 0.08, 2),
                    'action' => 'Iniciar inversión moderada',
                    'benefits' => [
                        'Balance riesgo/retorno',
                        'Diversificación',
                        'Crecimiento sostenido'
                    ]
                ];

                // Opción 3: Agresivo (100%)
                $proposals[] = [
                    'goal_type' => 'invest_aggressive',
                    'title' => 'Plan de Inversión Agresivo',
                    'subtitle' => 'Máximo potencial de crecimiento',
                    'icon' => '🚀',
                    'color' => '#EF4444',
                    'message' => "Invierte " . number_format($optimizedSavings, 0) . " €/mes en acciones y ETFs. Rendimiento estimado: 10-15% anual.", // ✅ CAMBIADO
                    'monthly_amount' => round($optimizedSavings, 2),
                    'projected_annual_return' => round($optimizedSavings * 12 * 0.12, 2),
                    'action' => 'Iniciar inversión agresiva',
                    'benefits' => [
                        'Alto potencial de retorno',
                        'Diversificación global',
                        'Crecimiento acelerado'
                    ]
                ];
                break;

            case 'travel':
                $tripCost = 3000;

                // Opción 1: Plan rápido (60%)
                $quickAmount = $optimizedSavings * 0.60;
                $quickMonths = $quickAmount > 0 ? ceil($tripCost / $quickAmount) : 0;
                $proposals[] = [
                    'goal_type' => 'travel_quick',
                    'title' => 'Viaje Rápido',
                    'subtitle' => 'Viaja lo antes posible',
                    'icon' => '✈️',
                    'color' => '#06B6D4',
                    'message' => "Ahorra " . number_format($quickAmount, 0) . " €/mes y viaja en {$quickMonths} meses.", // ✅ CAMBIADO
                    'monthly_amount' => round($quickAmount, 2),
                    'target_amount' => $tripCost,
                    'months_needed' => $quickMonths,
                    'action' => 'Iniciar ahorro rápido',
                    'benefits' => [
                        'Viaje en menos tiempo',
                        'Sin sacrificar otros gastos',
                        'Flexibilidad'
                    ]
                ];

                // Opción 2: Plan equilibrado (40%)
                $balancedAmount = $optimizedSavings * 0.40;
                $balancedMonths = $balancedAmount > 0 ? ceil($tripCost / $balancedAmount) : 0;
                $proposals[] = [
                    'goal_type' => 'travel_balanced',
                    'title' => 'Viaje Equilibrado',
                    'subtitle' => 'Balance entre tiempo y ahorro',
                    'icon' => '🌍',
                    'color' => '#10B981',
                    'message' => "Ahorra " . number_format($balancedAmount, 0) . " €/mes y viaja en {$balancedMonths} meses.", // ✅ CAMBIADO
                    'monthly_amount' => round($balancedAmount, 2),
                    'target_amount' => $tripCost,
                    'months_needed' => $balancedMonths,
                    'action' => 'Iniciar plan equilibrado',
                    'benefits' => [
                        'Sin presión financiera',
                        'Mantén otros objetivos',
                        'Ahorro sostenible'
                    ]
                ];

                // Opción 3: Plan económico (25%)
                $economicAmount = $optimizedSavings * 0.25;
                $economicMonths = $economicAmount > 0 ? ceil($tripCost / $economicAmount) : 0;
                $proposals[] = [
                    'goal_type' => 'travel_economic',
                    'title' => 'Viaje Económico',
                    'subtitle' => 'Ahorro mínimo mensual',
                    'icon' => '🏖️',
                    'color' => '#F59E0B',
                    'message' => "Ahorra solo " . number_format($economicAmount, 0) . " €/mes y viaja en {$economicMonths} meses.", // ✅ CAMBIADO
                    'monthly_amount' => round($economicAmount, 2),
                    'target_amount' => $tripCost,
                    'months_needed' => $economicMonths,
                    'action' => 'Iniciar plan económico',
                    'benefits' => [
                        'Mínimo impacto mensual',
                        'Flexibilidad total',
                        'Combina con otros objetivos'
                    ]
                ];
                break;

            case 'save_more':
                $emergencyTarget = $diagnosis['total_expenses'] * 6;

                // Opción 1: Intensivo (80%)
                $intensiveAmount = $optimizedSavings * 0.80;
                $intensiveMonths = $intensiveAmount > 0 ? ceil($emergencyTarget / $intensiveAmount) : 0;
                $proposals[] = [
                    'goal_type' => 'emergency_intensive',
                    'title' => 'Fondo de Emergencia Intensivo',
                    'subtitle' => 'Protección máxima rápida',
                    'icon' => '🛡️',
                    'color' => '#10B981',
                    'message' => "Construye tu fondo de emergencia en {$intensiveMonths} meses ahorrando " . number_format($intensiveAmount, 0) . " €/mes.", // ✅ CAMBIADO
                    'monthly_amount' => round($intensiveAmount, 2),
                    'target_amount' => round($emergencyTarget, 2),
                    'months_needed' => $intensiveMonths,
                    'action' => 'Iniciar ahorro intensivo',
                    'benefits' => [
                        'Seguridad rápida',
                        'Protección completa',
                        'Tranquilidad total'
                    ]
                ];

                // Opción 2: Moderado (50%)
                $moderateAmount = $optimizedSavings * 0.50;
                $moderateMonths = $moderateAmount > 0 ? ceil($emergencyTarget / $moderateAmount) : 0;
                $proposals[] = [
                    'goal_type' => 'emergency_moderate',
                    'title' => 'Fondo de Emergencia Moderado',
                    'subtitle' => 'Protección equilibrada',
                    'icon' => '💼',
                    'color' => '#3B82F6',
                    'message' => "Construye tu fondo en {$moderateMonths} meses ahorrando " . number_format($moderateAmount, 0) . " €/mes.", // ✅ CAMBIADO
                    'monthly_amount' => round($moderateAmount, 2),
                    'target_amount' => round($emergencyTarget, 2),
                    'months_needed' => $moderateMonths,
                    'action' => 'Iniciar ahorro moderado',
                    'benefits' => [
                        'Balance sostenible',
                        'Flexibilidad',
                        'Sin sacrificios extremos'
                    ]
                ];

                // Opción 3: Flexible (30%)
                $flexibleAmount = $optimizedSavings * 0.30;
                $flexibleMonths = $flexibleAmount > 0 ? ceil($emergencyTarget / $flexibleAmount) : 0;
                $proposals[] = [
                    'goal_type' => 'emergency_flexible',
                    'title' => 'Fondo de Emergencia Flexible',
                    'subtitle' => 'Ahorro cómodo y constante',
                    'icon' => '🌱',
                    'color' => '#8B5CF6',
                    'message' => "Construye tu fondo sin presión en {$flexibleMonths} meses con " . number_format($flexibleAmount, 0) . " €/mes.", // ✅ CAMBIADO
                    'monthly_amount' => round($flexibleAmount, 2),
                    'target_amount' => round($emergencyTarget, 2),
                    'months_needed' => $flexibleMonths,
                    'action' => 'Iniciar ahorro flexible',
                    'benefits' => [
                        'Sin presión',
                        'Combina con otros objetivos',
                        'Sostenible largo plazo'
                    ]
                ];
                break;
            case 'organize':
                // Este objetivo NO genera metas con dinero, sino recomendaciones
                $proposals[] = [
                    'goal_type' => 'organize',
                    'title' => 'Organización Financiera',
                    'subtitle' => 'Control total de tu dinero',
                    'icon' => '📊',
                    'color' => '#8B5CF6',
                    'message' => "Optimiza tus gastos y libera " . number_format($diagnosis['saving_potential'], 0) . " €/mes adicionales con estas acciones concretas.", // ✅ CAMBIADO
                    'monthly_savings' => round($diagnosis['saving_potential'], 2),
                    'monthly_amount' => 0, // ← No tiene cuota mensual
                    'action' => 'Ver plan de optimización',
                    'benefits' => [
                        'Visibilidad total de gastos',
                        'Identificar fugas de dinero',
                        'Mejores decisiones financieras'
                    ],
                    'quick_wins' => $this->generateQuickWins($diagnosis), // ← Consejos específicos
                ];
                break;

            // 🔥 AGREGAR ESTE CASO:
            case 'purchase':
                if ($userGoals->purchase_details) {
                    Log::info('🛒 Generando propuesta de compra con detalles: ' . json_encode($userGoals->purchase_details));

                    $itemName = $userGoals->purchase_details['type'] === 'other'
                        ? ($userGoals->purchase_details['custom_item'] ?? 'tu objetivo')
                        : $this->getPurchaseItemName($userGoals->purchase_details['type']);

                    $targetPrice = $userGoals->purchase_details['estimated_price'];
                    $desiredMonths = $userGoals->purchase_details['months'];

                    // Calcular si puede permitírselo
                    $canAfford = ($optimizedSavings * $desiredMonths) >= $targetPrice;

                    if ($canAfford) {
                        $monthlyNeeded = ceil($targetPrice / $desiredMonths);
                        $leftover = $optimizedSavings - $monthlyNeeded;

                        $proposals[] = [
                            'goal_type' => 'purchase',
                            'title' => "Compra de {$itemName}",
                            'subtitle' => '¡Puedes conseguirlo!',
                            'icon' => '🎯',
                            'color' => '#F59E0B',
                            'can_afford' => true,
                            'message' => "¡Excelente! Puedes ahorrar para {$itemName} en {$desiredMonths} meses con una cuota de " . number_format($monthlyNeeded, 0) . " €/mes. Incluso te sobrarían " . number_format($leftover, 0) . " €/mes.", // ✅ CAMBIADO
                            'monthly_amount' => $monthlyNeeded,
                            'target_amount' => $targetPrice,
                            'months_needed' => $desiredMonths,
                            'leftover_monthly' => round($leftover, 2),
                            'action' => 'Activar plan de ahorro',
                            'benefits' => [
                                'Compra sin deudas',
                                'Ahorro disciplinado',
                                'Sobrante para otras metas'
                            ]
                        ];
                    } else {
                        $monthlyInstallment = ceil($targetPrice / $desiredMonths);
                        $realMonthsNeeded = $optimizedSavings > 0 ? ceil($targetPrice / $optimizedSavings) : 999;

                        $proposals[] = [
                            'goal_type' => 'purchase',
                            'title' => "Compra de {$itemName}",
                            'subtitle' => 'Opciones disponibles',
                            'icon' => '🎯',
                            'color' => '#F59E0B',
                            'can_afford' => false,
                            'message' => "Tu objetivo cuesta " . number_format($targetPrice, 0) . " €. Con tu ahorro actual tardarías {$realMonthsNeeded} meses. Pero podrías tenerlo ya con una cuota de " . number_format($monthlyInstallment, 0) . " €/mes.", // ✅ CAMBIADO
                            'saving_option' => [
                                'monthly_amount' => round($optimizedSavings, 2),
                                'months_needed' => $realMonthsNeeded,
                            ],
                            'financing_option' => [
                                'monthly_installment' => $monthlyInstallment,
                                'months' => $desiredMonths,
                                'total_amount' => $targetPrice,
                            ],
                            'action' => 'Ver opciones de financiación',
                            'benefits' => [
                                'Acceso inmediato al producto',
                                'Cuotas manejables',
                                'Sin impacto en ahorro'
                            ]
                        ];
                    }
                } else {
                    Log::warning('⚠️ Objetivo "purchase" seleccionado pero sin purchase_details');
                }
                break;

            default:
                Log::warning("⚠️ Objetivo no reconocido: {$goalType}");
                break;
        }

        Log::info("📊 Propuestas generadas para {$goalType}: " . count($proposals));

        return $proposals;
    }

    private function getPurchaseItemName(string $type): string
    {
        $names = [
            'car' => 'un coche',
            'house' => 'una casa',
            'other' => 'tu objetivo',
        ];

        return $names[$type] ?? 'tu objetivo';
    }

    private function generateEmergencyFundProposal(array $diagnosis): array
    {
        $optimizedSavings = $diagnosis['optimized_savings'];
        $emergencyTarget = $diagnosis['total_expenses'] * 6;
        $monthsNeeded = $optimizedSavings > 0 ? ceil($emergencyTarget / $optimizedSavings) : 0;
        $recommendedAmount = min($optimizedSavings * 0.3, $emergencyTarget / 12); // 30% o lo que se necesite

        return [
            'goal_type' => 'emergency_fund',
            'title' => '💡 Fondo de Emergencia',
            'subtitle' => 'Recomendación adicional',
            'icon' => '🛡️',
            'color' => '#10B981',
            'message' => "Considera destinar " . number_format($recommendedAmount, 0) . " €/mes a un fondo de emergencia. Te daría seguridad ante imprevistos.", // ✅ CAMBIADO
            'monthly_amount' => round($recommendedAmount, 2),
            'target_amount' => round($emergencyTarget, 2),
            'months_needed' => ceil($emergencyTarget / $recommendedAmount),
            'action' => 'Agregar al plan',
            'benefits' => [
                'Protección ante imprevistos',
                'Tranquilidad financiera',
                'No afecta otros objetivos'
            ],
            'is_recommendation' => true
        ];
    }

    /**
     * Helper para nombres de objetivos
     */
    private function getGoalDisplayName(string $goalType): string
    {
        $names = [
            'save_more' => 'ahorrar más',
            'invest' => 'invertir',
            'travel' => 'viajar',
            'organize' => 'organizar finanzas',
            'purchase' => 'comprar',
        ];

        return $names[$goalType] ?? $goalType;
    }

    /**
     * Propuestas por defecto si no hay objetivos (MEJORADO)
     */
    private function getDefaultProposals(array $diagnosis): array
    {
        $optimizedSavings = $diagnosis['optimized_savings'];

        return [
            [
                'goal_type' => 'save_more',
                'title' => 'Empieza a Ahorrar',
                'subtitle' => 'Construye tu colchón financiero',
                'icon' => '🛡️',
                'color' => '#10B981',
                'message' => "Comienza ahorrando " . number_format($optimizedSavings, 0) . " €/mes. Es el primer paso hacia tu libertad financiera.", // ✅ CAMBIADO
                'monthly_amount' => round($optimizedSavings, 2),
                'action' => 'Iniciar ahorro',
                'benefits' => [
                    'Seguridad financiera',
                    'Fondo para emergencias',
                    'Base para otros objetivos'
                ]
            ],
            [
                'goal_type' => 'organize',
                'title' => 'Organiza tus Finanzas',
                'subtitle' => 'Control total de tu dinero',
                'icon' => '📊',
                'color' => '#8B5CF6',
                'message' => "Primero organiza tus gastos. Podrías liberar " . number_format($diagnosis['saving_potential'], 0) . " €/mes adicionales.", // ✅ CAMBIADO
                'monthly_savings' => round($diagnosis['saving_potential'], 2),
                'action' => 'Ver análisis',
                'benefits' => [
                    'Visibilidad de gastos',
                    'Identificar fugas de dinero',
                    'Mejores decisiones'
                ]
            ]
        ];
    }



    private function generateCombinedProposal(array $goals, array $diagnosis): array
    {
        $optimizedSavings = $diagnosis['optimized_savings'];
        $goalsCount = count($goals);
        $perGoalAmount = round($optimizedSavings / $goalsCount, 2);

        $goalNames = [];
        foreach ($goals as $goal) {
            $goalNames[] = $this->getGoalDisplayName($goal);
        }

        return [
            'goal_type' => 'combined',
            'title' => 'Plan Combinado',
            'subtitle' => 'Avanza en todos tus objetivos',
            'icon' => '🎯',
            'color' => '#8B5CF6',
            'message' => "Distribuye " . number_format($optimizedSavings, 0) . " €/mes entre tus {$goalsCount} objetivos: " . implode(', ', $goalNames) . ". Cada uno recibiría " . number_format($perGoalAmount, 0) . " €/mes.", // ✅ CAMBIADO
            'monthly_amount' => round($optimizedSavings, 2),
            'distribution' => array_map(function($goal) use ($perGoalAmount) {
                return [
                    'goal' => $goal,
                    'amount' => $perGoalAmount
                ];
            }, $goals),
            'action' => 'Activar plan combinado',
            'benefits' => [
                'Progreso en todos tus objetivos',
                'Diversificación de ahorro',
                'Flexibilidad para ajustar'
            ]
        ];
    }


    /**
     * Generar propuesta específica por tipo de objetivo
     */
    private function generateProposalForGoal(string $goalType, array $diagnosis, UserGoal $userGoals): ?array
    {
        $currentSavings = $diagnosis['current_savings'];
        $optimizedSavings = $diagnosis['optimized_savings'];

        switch ($goalType) {
            case 'invest':
                return [
                    'goal_type' => 'invest',
                    'title' => 'Plan de Inversión',
                    'subtitle' => 'Haz crecer tu dinero',
                    'icon' => '📈',
                    'color' => '#3B82F6',
                    'message' => "Podrías invertir " . number_format($optimizedSavings, 0) . " €/mes y generar aproximadamente " . number_format($optimizedSavings * 12 * 0.08, 0) . " € al año con retorno del 8%.", // ✅ CAMBIADO
                    'monthly_amount' => round($optimizedSavings, 2),
                    'projected_annual_return' => round($optimizedSavings * 12 * 0.08, 2),
                    'action' => 'Ver estrategia de inversión',
                    'benefits' => [
                        'Crecimiento de patrimonio',
                        'Diversificación de ingresos',
                        'Protección contra inflación'
                    ]
                ];

            case 'travel':
                $tripCost = 3000;
                $monthsNeeded = ceil($tripCost / $optimizedSavings);

                return [
                    'goal_type' => 'travel',
                    'title' => 'Viaje Soñado',
                    'subtitle' => 'Planifica tu próxima aventura',
                    'icon' => '✈️',
                    'color' => '#06B6D4',
                    'message' => "Podrías ahorrar para tu viaje en {$monthsNeeded} meses ahorrando " . number_format($optimizedSavings, 0) . " €/mes.", // ✅ CAMBIADO
                    'monthly_amount' => round($optimizedSavings, 2),
                    'target_amount' => $tripCost,
                    'months_needed' => $monthsNeeded,
                    'completion_date' => Carbon::now()->addMonths($monthsNeeded)->format('F Y'),
                    'action' => 'Crear meta de viaje',
                    'benefits' => [
                        'Viaje sin deudas',
                        'Experiencias memorables',
                        'Planificación sin estrés'
                    ]
                ];

            case 'purchase':
                if ($userGoals->purchase_details) {
                    return $this->generatePurchaseProposal($userGoals->purchase_details, $diagnosis);
                }
                break;

            case 'save_more':
                return [
                    'goal_type' => 'save_more',
                    'title' => 'Fondo de Emergencia',
                    'subtitle' => 'Construye tu colchón financiero',
                    'icon' => '🛡️',
                    'color' => '#10B981',
                    'message' => "Con " . number_format($optimizedSavings, 0) . " €/mes, tendrías un fondo de 6 meses en " . ceil((($diagnosis['total_expenses'] * 6) / $optimizedSavings)) . " meses.", // ✅ CAMBIADO
                    'monthly_amount' => round($optimizedSavings, 2),
                    'target_amount' => round($diagnosis['total_expenses'] * 6, 2),
                    'months_needed' => ceil((($diagnosis['total_expenses'] * 6) / $optimizedSavings)),
                    'action' => 'Iniciar fondo de emergencia',
                    'benefits' => [
                        'Seguridad financiera',
                        'Sin estrés ante imprevistos',
                        'Base para otros objetivos'
                    ]
                ];

            case 'organize':
                return [
                    'goal_type' => 'organize',
                    'title' => 'Organización Financiera',
                    'subtitle' => 'Control total de tu dinero',
                    'icon' => '📊',
                    'color' => '#8B5CF6',
                    'message' => "Optimiza tus gastos y libera " . number_format($diagnosis['saving_potential'], 0) . " €/mes adicionales.", // ✅ CAMBIADO
                    'monthly_savings' => round($diagnosis['saving_potential'], 2),
                    'action' => 'Optimizar presupuesto',
                    'benefits' => [
                        'Visibilidad total de gastos',
                        'Reducción de gastos innecesarios',
                        'Mejores decisiones financieras'
                    ],
                    'quick_wins' => $this->generateQuickWins($diagnosis)
                ];
        }

        return null;
    }

    /**
     * Generar propuesta específica para compra
     */
    private function generatePurchaseProposal(array $purchaseDetails, array $diagnosis): array
    {
        $itemName = $purchaseDetails['type'] === 'other'
            ? ($purchaseDetails['custom_item'] ?? 'tu objetivo')
            : $this->getPurchaseItemName($purchaseDetails['type']);

        $targetPrice = $purchaseDetails['estimated_price'];
        $desiredMonths = $purchaseDetails['months'];
        $optimizedSavings = $diagnosis['optimized_savings'];

        // ¿Puede permitírselo con ahorro optimizado?
        $canAfford = ($optimizedSavings * $desiredMonths) >= $targetPrice;

        if ($canAfford) {
            $monthlyNeeded = ceil($targetPrice / $desiredMonths);
            $leftover = $optimizedSavings - $monthlyNeeded;

            return [
                'goal_type' => 'purchase',
                'title' => "Compra de {$itemName}",
                'subtitle' => '¡Puedes conseguirlo!',
                'icon' => '🎯',
                'color' => '#F59E0B',
                'can_afford' => true,
                'message' => "¡Excelente! Puedes ahorrar para {$itemName} en {$desiredMonths} meses con una cuota de " . number_format($monthlyNeeded, 0) . " €/mes. Incluso te sobrarían " . number_format($leftover, 0) . " €/mes.", // ✅ CAMBIADO
                'monthly_amount' => $monthlyNeeded,
                'target_amount' => $targetPrice,
                'months_needed' => $desiredMonths,
                'leftover_monthly' => round($leftover, 2),
                'completion_date' => Carbon::now()->addMonths($desiredMonths)->format('F Y'),
                'action' => 'Activar plan de ahorro',
                'benefits' => [
                    'Compra sin deudas',
                    'Ahorro disciplinado',
                    'Sobrante para otras metas'
                ]
            ];
        } else {
            // No puede con ahorro actual - ofrecer financiación
            $monthlyInstallment = ceil($targetPrice / $desiredMonths);
            $realMonthsNeeded = ceil($targetPrice / $optimizedSavings);

            return [
                'goal_type' => 'purchase',
                'title' => "Compra de {$itemName}",
                'subtitle' => 'Opciones disponibles',
                'icon' => '🎯',
                'color' => '#F59E0B',
                'can_afford' => false,
                'message' => "Tu objetivo cuesta " . number_format($targetPrice, 0) . " €. Con tu ahorro actual tardarías {$realMonthsNeeded} meses. Pero podrías tenerlo ya con una cuota de " . number_format($monthlyInstallment, 0) . " €/mes.", // ✅ CAMBIADO
                'saving_option' => [
                    'monthly_amount' => round($optimizedSavings, 2),
                    'months_needed' => $realMonthsNeeded,
                    'completion_date' => Carbon::now()->addMonths($realMonthsNeeded)->format('F Y'),
                ],
                'financing_option' => [
                    'monthly_installment' => $monthlyInstallment,
                    'months' => $desiredMonths,
                    'total_amount' => $targetPrice,
                ],
                'action' => 'Ver opciones de financiación',
                'benefits' => [
                    'Acceso inmediato al producto',
                    'Cuotas manejables',
                    'Sin impacto en ahorro'
                ]
            ];
        }
    }

    private function generateQuickWins(array $diagnosis): array
    {
        $quickWins = [];

        // Analizar categorías con mayor gasto
        foreach ($diagnosis['top_spending_categories'] as $category) {
            if ($category['percentage'] > 25 && in_array($category['category'], ['entertainment', 'shopping', 'food'])) {
                $quickWins[] = [
                    'category' => $category['name'],
                    'current_spending' => $category['amount'],
                    'suggested_reduction' => round($category['amount'] * 0.15, 2), // 15% reducción
                    'tip' => $this->getReductionTip($category['category'])
                ];
            }
        }

        return $quickWins;
    }

    private function getReductionTip(string $category): string
    {
        $tips = [
            'food' => 'Planifica tus comidas semanalmente y reduce pedidos a domicilio',
            'entertainment' => 'Revisa suscripciones que no uses y busca alternativas gratuitas',
            'shopping' => 'Implementa la regla de 24h antes de compras no esenciales',
            'transport' => 'Considera transporte público o compartir viajes',
        ];

        return $tips[$category] ?? 'Evalúa si estos gastos son realmente necesarios';
    }

    /**
     * Propuestas por defecto si no hay objetivos definidos
     */


    /**
     * Helpers para nombres de categorías
     */
    private function getCategoryName(string $category): string
    {
        $names = [
            'food' => 'Alimentación',
            'transport' => 'Transporte',
            'shopping' => 'Compras',
            'entertainment' => 'Ocio',
            'utilities' => 'Servicios',
            'health' => 'Salud',
            'other' => 'Otros',
        ];

        return $names[$category] ?? ucfirst($category);
    }

    private function getCategoryIcon(string $category): string
    {
        $icons = [
            'food' => '🍽️',
            'transport' => '🚗',
            'shopping' => '🛍️',
            'entertainment' => '🎬',
            'utilities' => '⚡',
            'health' => '🏥',
            'other' => '💰',
        ];

        return $icons[$category] ?? '💰';
    }

    private function getCategoryColor(string $category): string
    {
        $colors = [
            'food' => '#EF4444',
            'transport' => '#3B82F6',
            'shopping' => '#8B5CF6',
            'entertainment' => '#F59E0B',
            'utilities' => '#10B981',
            'health' => '#EC4899',
            'other' => '#6B7280',
        ];

        return $colors[$category] ?? '#6B7280';
    }

}
