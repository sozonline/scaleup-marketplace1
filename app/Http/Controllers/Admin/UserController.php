<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index()
    {
        $users = User::with('roles')->paginate(20);
        return view('admin.users.index', compact('users'));
    }

    public function show($id)
    {
        $user = User::with('roles', 'franchises', 'applications')->findOrFail($id);
        return view('admin.users.show', compact('user'));
    }

    public function assignRole($id, Request $request)
    {
        $user = User::findOrFail($id);
        $user->syncRoles([$request->role]);

        return back()->with('success', 'Роль успешно назначена');
    }
}

