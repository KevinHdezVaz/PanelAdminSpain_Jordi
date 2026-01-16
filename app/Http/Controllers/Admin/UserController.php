<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class UserController extends Controller
{
    /**
     * Display a listing of users.
     */
    public function index(Request $request)
    {
        $search = $request->get('search');

        $users = DB::table('users')
            ->leftJoin('user_profiles', 'users.id', '=', 'user_profiles.user_id')
            ->leftJoin('activated_plans', 'users.id', '=', 'activated_plans.user_id')
            ->select(
                'users.*',
                'user_profiles.phone as profile_phone',
                'user_profiles.country',
                'activated_plans.status as subscription_status',
                'activated_plans.plan_name',
                'activated_plans.plan_type',
                'activated_plans.activation_date as subscription_start',
                'activated_plans.expected_completion_date as subscription_end'
            )
            ->when($search, function ($query, $search) {
                return $query->where('users.name', 'like', "%{$search}%")
                    ->orWhere('users.email', 'like', "%{$search}%");
            })
            ->orderBy('users.created_at', 'desc')
            ->paginate(15);

        // ✅ NUEVO: Clustering de usuarios por perfil financiero
        $userProfiles = $this->getUserFinancialProfiles();

        return view('admin.usuarios.index', compact('users', 'userProfiles'));
    }

    /**
     * ✅ NUEVO: Clasificar usuarios por perfil financiero
     */
    private function getUserFinancialProfiles()
    {
        $startDate = now()->subDays(90); // Últimos 90 días

        // Calcular ahorro por usuario (ingresos - gastos)
        $userSavings = DB::table('bank_transactions')
            ->where('transaction_date', '>=', $startDate)
            ->select(
                'user_id',
                DB::raw('SUM(CASE WHEN type = "credit" THEN ABS(amount) ELSE 0 END) as income'),
                DB::raw('SUM(CASE WHEN type = "debit" THEN ABS(amount) ELSE 0 END) as expenses')
            )
            ->groupBy('user_id')
            ->get()
            ->map(function($user) {
                $user->savings = $user->income - $user->expenses;
                $user->savings_rate = $user->income > 0
                    ? (($user->savings / $user->income) * 100)
                    : 0;
                return $user;
            });

        // Clasificar usuarios en perfiles
        $profiles = [
            'savers' => $userSavings->filter(fn($u) => $u->savings_rate >= 30)->count(),
            'balanced' => $userSavings->filter(fn($u) => $u->savings_rate >= 10 && $u->savings_rate < 30)->count(),
            'spenders' => $userSavings->filter(fn($u) => $u->savings_rate >= 0 && $u->savings_rate < 10)->count(),
            'at_risk' => $userSavings->filter(fn($u) => $u->savings_rate < 0)->count(),
        ];

        // Calcular promedios por perfil
        $avgByProfile = [
            'savers_avg' => $userSavings->filter(fn($u) => $u->savings_rate >= 30)->avg('savings_rate') ?? 0,
            'balanced_avg' => $userSavings->filter(fn($u) => $u->savings_rate >= 10 && $u->savings_rate < 30)->avg('savings_rate') ?? 0,
            'spenders_avg' => $userSavings->filter(fn($u) => $u->savings_rate >= 0 && $u->savings_rate < 10)->avg('savings_rate') ?? 0,
            'at_risk_avg' => $userSavings->filter(fn($u) => $u->savings_rate < 0)->avg('savings_rate') ?? 0,
        ];

        return array_merge($profiles, $avgByProfile);
    }

    /**
     * Display the specified user.
     */

    /**
     * Display the specified user.
     */
    public function show($id)
    {
        $user = DB::table('users')
            ->leftJoin('user_profiles', 'users.id', '=', 'user_profiles.user_id')
            ->leftJoin('activated_plans', 'users.id', '=', 'activated_plans.user_id')
            ->select(
                'users.*',
                'user_profiles.phone as profile_phone',
                'user_profiles.country',
                'user_profiles.onesignal_player_id',
                'activated_plans.status as subscription_status',
                'activated_plans.plan_name',
                'activated_plans.plan_type',
                'activated_plans.monthly_commitment',
                'activated_plans.expected_monthly_savings',
                'activated_plans.activation_date as subscription_start',
                'activated_plans.expected_completion_date as subscription_end',
                'activated_plans.selected_proposals',
                'activated_plans.review_count'
            )
            ->where('users.id', $id)
            ->first();

        if (!$user) {
            return redirect()->route('admin.usuarios.index')
                ->with('error', 'Usuario no encontrado');
        }

        // ==================== PERFIL FINANCIERO ====================
        $startDate = now()->subDays(90);

        $financialSummary = DB::table('bank_transactions')
            ->where('user_id', $id)
            ->where('transaction_date', '>=', $startDate)
            ->select(
                DB::raw('SUM(CASE WHEN type = "credit" THEN ABS(amount) ELSE 0 END) as total_income'),
                DB::raw('SUM(CASE WHEN type = "debit" THEN ABS(amount) ELSE 0 END) as total_expenses'),
                DB::raw('COUNT(*) as transaction_count')
            )
            ->first();

        $savings = $financialSummary->total_income - $financialSummary->total_expenses;
        $savingsRate = $financialSummary->total_income > 0
            ? ($savings / $financialSummary->total_income) * 100
            : 0;

        // Clasificación del usuario
        $userProfile = 'En Riesgo';
        $profileColor = '#ef4444';
        $profileIcon = 'ni-alert-circle-exc';

        if ($savingsRate >= 30) {
            $userProfile = 'Ahorrador';
            $profileColor = '#10b981';
            $profileIcon = 'ni-chart-pie-35';
        } elseif ($savingsRate >= 10) {
            $userProfile = 'Equilibrado';
            $profileColor = '#3b82f6';
            $profileIcon = 'ni-money-coins';
        } elseif ($savingsRate >= 0) {
            $userProfile = 'Gastador';
            $profileColor = '#f59e0b';
            $profileIcon = 'ni-cart';
        }

        // Balance actual de cuentas bancarias
        $currentBalance = DB::table('bank_accounts')
            ->where('user_id', $id)
            ->where('is_active', 1)
            ->sum('balance');

        // ==================== METAS ACTIVAS ====================
        $activeGoals = DB::table('goals')
            ->where('user_id', $id)
            ->orderByRaw("CASE
            WHEN status = 'active' THEN 1
            WHEN status = 'paused' THEN 2
            WHEN status = 'completed' THEN 3
            ELSE 4
        END")
            ->orderBy('created_at', 'desc')
            ->get();

        $totalInGoals = $activeGoals->where('status', 'active')->sum('current_amount');

        // ==================== TRANSACCIONES POR CATEGORÍA ====================
        $categorySpending = DB::table('bank_transactions')
            ->where('user_id', $id)
            ->where('type', 'debit')
            ->where('transaction_date', '>=', $startDate)
            ->whereNotNull('category')
            ->select(
                'category',
                DB::raw('COUNT(*) as count'),
                DB::raw('SUM(ABS(amount)) as total')
            )
            ->groupBy('category')
            ->orderByDesc('total')
            ->limit(5)
            ->get()
            ->map(function($item) {
                $item->category_name = $this->translateBankCategory($item->category);
                return $item;
            });

        // ==================== ACTIVIDAD RECIENTE ====================
        $recentSessions = DB::table('user_sessions')
            ->where('user_id', $id)
            ->orderBy('session_start', 'desc')
            ->limit(5)
            ->get();

        $avgSessionTime = DB::table('user_sessions')
            ->where('user_id', $id)
            ->whereNotNull('duration_seconds')
            ->avg('duration_seconds');

        $totalSessions = DB::table('user_sessions')
            ->where('user_id', $id)
            ->count();

        // Pantallas más visitadas
        $topScreens = DB::table('screen_views')
            ->where('user_id', $id)
            ->select('screen_name', DB::raw('COUNT(*) as views'))
            ->groupBy('screen_name')
            ->orderByDesc('views')
            ->limit(5)
            ->get();

        // ==================== EVOLUCIÓN MENSUAL (últimos 6 meses) ====================
        $monthlyEvolution = DB::table('bank_transactions')
            ->where('user_id', $id)
            ->where('transaction_date', '>=', now()->subMonths(6))
            ->select(
                DB::raw('DATE_FORMAT(transaction_date, "%Y-%m") as month'),
                'type',
                DB::raw('SUM(ABS(amount)) as total')
            )
            ->groupBy('month', 'type')
            ->orderBy('month')
            ->get()
            ->groupBy('month')
            ->map(function($group, $month) {
                $credit = $group->where('type', 'credit')->first();
                $debit = $group->where('type', 'debit')->first();

                return [
                    'month' => \Carbon\Carbon::parse($month . '-01')->format('M Y'),
                    'income' => $credit ? abs($credit->total) : 0,
                    'expenses' => $debit ? abs($debit->total) : 0,
                ];
            })
            ->values();

        // ==================== TRANSACCIONES RECIENTES ====================
        $transactions = DB::table('bank_transactions')
            ->where('user_id', $id)
            ->orderBy('transaction_date', 'desc')
            ->limit(10)
            ->get();

        // ==================== COMPARACIÓN CON OTROS USUARIOS ====================
        $allUsersSavingsRate = DB::table('bank_transactions')
            ->where('transaction_date', '>=', $startDate)
            ->select(
                'user_id',
                DB::raw('SUM(CASE WHEN type = "credit" THEN ABS(amount) ELSE 0 END) as income'),
                DB::raw('SUM(CASE WHEN type = "debit" THEN ABS(amount) ELSE 0 END) as expenses')
            )
            ->groupBy('user_id')
            ->get()
            ->map(function($u) {
                $savings = $u->income - $u->expenses;
                return $u->income > 0 ? ($savings / $u->income) * 100 : 0;
            })
            ->filter(fn($rate) => $rate > 0)
            ->sort()
            ->values();

        $betterThan = 0;
        if ($allUsersSavingsRate->count() > 0) {
            $position = $allUsersSavingsRate->search(function($rate) use ($savingsRate) {
                return $rate >= $savingsRate;
            });
            $betterThan = $position !== false
                ? round(($position / $allUsersSavingsRate->count()) * 100, 1)
                : 100;
        }

        return view('admin.usuarios.show', compact(
            'user',
            'financialSummary',
            'savings',
            'savingsRate',
            'userProfile',
            'profileColor',
            'profileIcon',
            'currentBalance',
            'activeGoals',
            'totalInGoals',
            'categorySpending',
            'recentSessions',
            'avgSessionTime',
            'totalSessions',
            'topScreens',
            'monthlyEvolution',
            'transactions',
            'betterThan'
        ));
    }

    /**
     * Helper para traducir categorías bancarias
     */
    private function translateBankCategory($category)
    {
        $translations = [
            'FOOD' => 'Alimentación',
            'TRANSPORT' => 'Transporte',
            'SHOPPING' => 'Compras',
            'ENTERTAINMENT' => 'Entretenimiento',
            'HEALTH' => 'Salud',
            'BILLS' => 'Facturas',
            'TRANSFER' => 'Transferencias',
            'CASH' => 'Efectivo',
            'OTHER' => 'Otros',
        ];

        return $translations[$category] ?? ucfirst(strtolower($category));
    }

    /**
     * Remove the specified user from sshowtorage.
     */
    public function destroy($id)
    {
        try {
            DB::table('users')->where('id', $id)->delete();

            return redirect()->route('admin.usuarios.index')
                ->with('success', 'Usuario eliminado correctamente');
        } catch (\Exception $e) {
            return redirect()->route('admin.usuarios.index')
                ->with('error', 'Error al eliminar usuario: ' . $e->getMessage());
        }
    }
}
