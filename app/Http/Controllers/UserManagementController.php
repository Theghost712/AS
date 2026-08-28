<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class UserManagementController extends Controller
{
    public function index(): View
    {
        return view('users.index', ['users' => User::latest()->get()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'unique:users,email'],
            'role' => ['required', 'in:admin,manager,storekeeper,viewer'],
            'password' => ['required', 'string', 'min:8'],
        ]);

        DB::transaction(function () use ($data): void {
            $user = User::create($data);
            $user->employee()->create([
                'employee_no' => 'USR-'.str_pad((string) $user->id, 5, '0', STR_PAD_LEFT),
                'name' => $user->name,
                'email' => $user->email,
                'status' => 'active',
            ]);
        });

        return back()->with('success', 'Mtumiaji ameongezwa na sasa anaonekana kwenye Current stock and ownership.');
    }
}
