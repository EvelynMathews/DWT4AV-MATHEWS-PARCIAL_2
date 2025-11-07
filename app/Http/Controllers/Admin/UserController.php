<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index()
    {
        $search = request('search');

        $users = User::query();

        if ($search) {
            $users = $users->where(function($query) use ($search) {
                $query->where('first_name', 'LIKE', "%{$search}%")
                      ->orWhere('last_name', 'LIKE', "%{$search}%")
                      ->orWhere('email', 'LIKE', "%{$search}%");
            });
        }

        $users = $users->orderBy('created_at', 'desc')->get();

        return view('admin.users', compact('users'));
    }

    public function create()
    {
        return view('admin.user-new');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6|confirmed',
            'phone' => 'nullable|string|max:20',
            'role' => 'required|in:admin,editor,customer',
            'user_type' => 'nullable|in:Cliente,VIP,Premium,Cliente frecuente',
            'status' => 'required|in:Activo,Inactivo,Suspendido',
        ]);

        $validated['password'] = bcrypt($validated['password']);

        User::create($validated);

        return redirect()->route('admin.users.index')->with('success', 'Usuario creado exitosamente');
    }

    public function show(string $id)
    {
        $user = User::with(['orders' => function($query) {
            $query->with('items.product')->orderBy('created_at', 'desc');
        }])->findOrFail($id);

        return view('admin.user-view', compact('user'));
    }

    public function edit(string $id)
    {
        $user = User::findOrFail($id);
        return view('admin.user-edit', compact('user'));
    }

    public function update(Request $request, string $id)
    {
        $user = User::findOrFail($id);

        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $id,
            'password' => 'nullable|string|min:6|confirmed',
            'phone' => 'nullable|string|max:20',
            'role' => 'required|in:admin,editor,customer',
            'user_type' => 'nullable|in:Cliente,VIP,Premium,Cliente frecuente',
            'status' => 'required|in:Activo,Inactivo,Suspendido',
        ]);

        if (empty($validated['password'])) {
            unset($validated['password']);
        } else {
            $validated['password'] = bcrypt($validated['password']);
        }

        $user->update($validated);

        return redirect()->route('admin.users.index')->with('success', 'Usuario actualizado exitosamente');
    }

    public function destroy(string $id)
    {
        if (auth()->check() && auth()->user()->role !== 'admin') {
            abort(403, 'No tienes permisos para eliminar usuarios');
        }

        $user = User::findOrFail($id);
        $user->delete();

        return redirect()->route('admin.users.index')->with('success', 'Usuario eliminado exitosamente');
    }
}
