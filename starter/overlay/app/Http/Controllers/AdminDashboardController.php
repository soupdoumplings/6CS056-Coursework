<?php

namespace App\Http\Controllers;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\View\View;

class AdminDashboardController extends Controller
{
    public function __invoke(): View
    {
        return view('account.admin', [
            'totalUsers' => User::query()->count(),
            'curatorCount' => User::query()->where('role', UserRole::Curator->value)->count(),
            'adminCount' => User::query()->where('role', UserRole::Administrator->value)->count(),
            'users' => User::query()
                ->select(['id', 'name', 'email', 'role', 'created_at'])
                ->orderByDesc('created_at')
                ->orderByDesc('id')
                ->paginate(10),
        ]);
    }
}
