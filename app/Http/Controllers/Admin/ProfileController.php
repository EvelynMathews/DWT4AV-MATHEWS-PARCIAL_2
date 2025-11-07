<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\ProfileUpdateRequest;
use App\Http\Requests\PasswordUpdateRequest;
use App\Models\Product;
use App\Models\Order;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class ProfileController extends Controller
{
    public function index()
    {
        $user = auth()->user() ?? User::where('role', 'admin')->first();

        $totalProducts = Product::count();
        $totalUsers = User::where('role', 'customer')->count();
        $totalOrders = Order::count();
        $lastAccess = $user->updated_at ?? now();

        return view('admin.profile', compact('user', 'totalProducts', 'totalUsers', 'totalOrders', 'lastAccess'));
    }

    public function update(ProfileUpdateRequest $request)
    {
        $user = auth()->user() ?? User::where('role', 'admin')->first();

        $validated = $request->validated();

        $user->update([
            'first_name' => $validated['first_name'],
            'last_name' => $validated['last_name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? null,
        ]);

        return redirect()->route('admin.profile')->with('success', 'Perfil actualizado correctamente');
    }

    public function updatePassword(PasswordUpdateRequest $request)
    {
        $user = auth()->user() ?? User::where('role', 'admin')->first();

        $validated = $request->validated();

        if (!Hash::check($validated['current_password'], $user->password)) {
            return back()->withErrors(['current_password' => 'La contraseña actual es incorrecta'])->withInput();
        }

        $user->update([
            'password' => bcrypt($validated['password']),
        ]);

        return redirect()->route('admin.profile')->with('success', 'Contraseña cambiada correctamente');
    }
}
