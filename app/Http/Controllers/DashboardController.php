<?php

namespace App\Http\Controllers;

use App\Models\Asset;
use App\Models\AssetMovement;
use App\Models\Category;
use App\Models\Department;
use App\Models\Employee;
use App\Models\Location;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function overview(): View
    {
        return view('pages.overview', $this->dashboardData());
    }

    public function registerAsset(): View
    {
        return view('pages.register-asset', [
            'categories' => Category::orderBy('name')->get(),
            'locations' => Location::orderBy('name')->get(),
        ]);
    }

    public function currentStock(): View
    {
        return view('pages.current-stock', [
            'assets' => Asset::with(['category', 'employee', 'department'])->latest()->get(),
            'categories' => Category::orderBy('name')->get(),
            'employees' => Employee::with('department')->orderBy('name')->get(),
        ]);
    }

    public function movementHistory(): View
    {
        return view('pages.movement-history', [
            'movements' => AssetMovement::with(['asset', 'user', 'fromEmployee', 'toEmployee'])->latest('moved_at')->get(),
        ]);
    }

    public function usersPermissions(): View
    {
        abort_unless(auth()->user()->isAdmin(), 403);

        return view('pages.users-permissions', ['users' => User::latest()->get()]);
    }

    public function geminiAssistant(): View
    {
        return view('pages.gemini-assistant');
    }

    private function dashboardData(): array
    {
        return [
            'stats' => [
                'assets' => Asset::count(),
                'available' => Asset::where('status', 'available')->sum('available_quantity'),
                'assigned' => Asset::whereNotNull('employee_id')->count(),
                'attention' => Asset::whereIn('status', ['lost', 'damaged'])->count(),
            ],
            'recentMovements' => AssetMovement::with(['asset', 'user'])->latest('moved_at')->limit(6)->get(),
        ];
    }
}
