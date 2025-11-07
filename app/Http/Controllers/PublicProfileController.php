<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use App\Http\Requests\PasswordUpdateRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class PublicProfileController extends Controller
{
    public function index()
    {
        $user = auth('web')->user();

        if (!$user) {
            return redirect()->route('login');
        }

        $orders = $user->orders()->with(['items.product.images'])->orderBy('created_at', 'desc')->get();

        return view('public.profile', compact('user', 'orders'));
    }

    public function update(ProfileUpdateRequest $request)
    {
        $user = auth('web')->user();

        if (!$user) {
            return redirect()->route('login');
        }

        $validated = $request->validated();

        $user->update([
            'first_name' => $validated['first_name'],
            'last_name' => $validated['last_name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? null,
        ]);

        return redirect()->route('profile')->with('success', 'Perfil actualizado correctamente');
    }

    public function updatePassword(PasswordUpdateRequest $request)
    {
        $user = auth('web')->user();

        if (!$user) {
            return redirect()->route('login');
        }

        $validated = $request->validated();

        if (!Hash::check($validated['current_password'], $user->password)) {
            return back()->withErrors(['current_password' => 'La contraseña actual es incorrecta'])->withInput();
        }

        $user->update([
            'password' => bcrypt($validated['password']),
        ]);

        return redirect()->route('profile')->with('success', 'Contraseña cambiada correctamente');
    }
}
