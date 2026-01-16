<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Models\Goal;

class UserGoal extends Model
{
    protected $fillable = [
        'user_id',
        'goals',
        'purchase_details',
    ];

    protected $casts = [
        'goals' => 'array',
        'purchase_details' => 'array',
    ];

    // Relaciones
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function detailedGoals(): HasMany
    {
        return $this->hasMany(Goal::class, 'user_goal_id');
    }

    // Método helper para crear metas detalladas automáticamente
    public function createDetailedGoals(): void
    {
        $templates = $this->getGoalTemplates();

        foreach ($this->goals as $goalType) {
            // Evitar duplicados
            $exists = $this->detailedGoals()
                ->where('goal_type', $goalType)
                ->exists();

            if ($exists) {
                continue;
            }

            $template = $templates[$goalType] ?? null;

            if (!$template) {
                continue;
            }

            // Personalizar si es compra
            if ($goalType === 'purchase' && $this->purchase_details) {
                $template = $this->customizePurchaseTemplate($template, $this->purchase_details);
            }

            $deadline = now()->addMonths($template['months']);

            Goal::create([
                'user_id' => $this->user_id,
                'user_goal_id' => $this->id,
                'title' => $template['title'],
                'description' => $template['description'],
                'category' => $template['category'],
                'icon' => $template['icon'],
                'color' => $template['color'],
                'target_amount' => $template['target_amount'],
                'current_amount' => 0,
                'monthly_contribution' => $template['monthly_contribution'],
                'deadline' => $deadline,
                'status' => 'active',
                'priority' => 'medium',
                'goal_type' => $goalType,
                'metadata' => [
                    'source' => 'onboarding',
                    'created_from_user_goal' => true,
                ],
            ]);
        }
    }

    private function getGoalTemplates(): array
    {
        return [
            'save_more' => [
                'title' => 'Fondo de Emergencia',
                'description' => 'Construye un colchón financiero para imprevistos',
                'category' => 'ahorro',
                'icon' => 'savings',
                'color' => '#10B981',
                'target_amount' => 10000,
                'monthly_contribution' => 500,
                'months' => 20,
            ],
            'travel' => [
                'title' => 'Viaje de Ensueño',
                'description' => 'Ahorra para tu próximo gran viaje',
                'category' => 'viaje',
                'icon' => 'flight_takeoff',
                'color' => '#3B82F6',
                'target_amount' => 15000,
                'monthly_contribution' => 750,
                'months' => 20,
            ],
            'invest' => [
                'title' => 'Capital de Inversión',
                'description' => 'Ahorra para comenzar a invertir',
                'category' => 'inversion',
                'icon' => 'trending_up',
                'color' => '#8B5CF6',
                'target_amount' => 20000,
                'monthly_contribution' => 1000,
                'months' => 20,
            ],
            'purchase' => [
                'title' => 'Compra Importante',
                'description' => 'Ahorra para tu próxima gran compra',
                'category' => 'compra',
                'icon' => 'shopping_bag',
                'color' => '#F59E0B',
                'target_amount' => 5000,
                'monthly_contribution' => 500,
                'months' => 10,
            ],
            'debt_free' => [
                'title' => 'Liberarse de Deudas',
                'description' => 'Plan para pagar tus deudas',
                'category' => 'deudas',
                'icon' => 'payment',
                'color' => '#EF4444',
                'target_amount' => 5000,
                'monthly_contribution' => 500,
                'months' => 10,
            ],
            'education' => [
                'title' => 'Educación Continua',
                'description' => 'Invierte en tu formación profesional',
                'category' => 'educacion',
                'icon' => 'school',
                'color' => '#EC4899',
                'target_amount' => 8000,
                'monthly_contribution' => 400,
                'months' => 20,
            ],
        ];
    }

    private function customizePurchaseTemplate(array $template, array $purchaseDetails): array
    {
        $types = [
            'car' => ['title' => 'Comprar Auto', 'icon' => 'directions_car'],
            'house' => ['title' => 'Comprar Casa', 'icon' => 'home'],
            'phone' => ['title' => 'Nuevo Teléfono', 'icon' => 'phone_iphone'],
            'laptop' => ['title' => 'Nueva Laptop', 'icon' => 'laptop_mac'],
            'other' => [
                'title' => $purchaseDetails['custom_item'] ?? 'Compra Importante',
                'icon' => 'shopping_cart'
            ],
        ];

        $type = $purchaseDetails['type'] ?? 'other';
        $typeInfo = $types[$type] ?? $types['other'];

        $template['title'] = $typeInfo['title'];
        $template['icon'] = $typeInfo['icon'];
        $template['target_amount'] = $purchaseDetails['estimated_price'] ?? 5000;
        $template['months'] = $purchaseDetails['months'] ?? 12;
        $template['monthly_contribution'] = round($template['target_amount'] / $template['months'], 2);

        return $template;
    }
}