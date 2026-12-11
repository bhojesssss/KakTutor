<?php

namespace App\Http\Controllers\Auth;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\RegisterRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class RegisterController extends Controller
{
    /**
     * Tampilkan form daftar. Role bisa dipilih lewat URL: /register?role=tutor
     */
    public function create(Request $request): View
    {
        $selectedRole = in_array($request->query('role'), UserRole::registrable(), true)
            ? $request->query('role')
            : UserRole::Student->value;

        return view('auth.register', compact('selectedRole'));
    }

    /**
     * Simpan akun baru, langsung login, lalu arahkan ke dashboard.
     */
    public function store(RegisterRequest $request): RedirectResponse
    {
        $data = $request->validated();

        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone'] ?? null,
            'password' => $data['password'], // otomatis di-hash (cast 'hashed' di model User)
            'role' => $data['role'],
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        $message = $user->isTutor()
            ? __('auth.register.success_tutor')
            : __('auth.register.success_student', ['name' => $user->name]);

        return redirect()->route($user->role->dashboardRoute())->with('success', $message);
    }
}
