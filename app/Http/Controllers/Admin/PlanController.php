<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PlanController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->get('search');
        $status = $request->get('status');

        $query = DB::table('activated_plans')
            ->join('users', 'activated_plans.user_id', '=', 'users.id')
            ->select(
                'activated_plans.*',
                'users.name as user_name',
                'users.email as user_email'
            );

        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('users.name', 'like', "%{$search}%")
                    ->orWhere('users.email', 'like', "%{$search}%")
                    ->orWhere('activated_plans.plan_name', 'like', "%{$search}%");
            });
        }

        if ($status) {
            $query->where('activated_plans.status', $status);
        }

        $plans = $query->orderBy('activated_plans.created_at', 'desc')->paginate(15);

        return view('admin.planes.index', compact('plans'));
    }

    public function show($id)
    {
        $plan = DB::table('activated_plans')
            ->join('users', 'activated_plans.user_id', '=', 'users.id')
            ->select('activated_plans.*', 'users.name as user_name', 'users.email as user_email')
            ->where('activated_plans.id', $id)
            ->first();

        if (!$plan) {
            return redirect()->route('admin.planes.index')->with('error', 'Plan no encontrado');
        }

        return view('admin.planes.show', compact('plan'));
    }
}
