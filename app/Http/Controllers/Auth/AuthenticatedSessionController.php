<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use App\Models\LogAktivitas;

class AuthenticatedSessionController extends Controller
{
    public function create(): View
    {
        return view('auth.login');
    }

 public function store(LoginRequest $request): RedirectResponse
{
    $request->authenticate();
    $request->session()->regenerate();

    $user = Auth::user(); // ✅ ambil user yang baru login
    LogAktivitas::catat($user, 'login', 'Login ke sistem');

    $role = $user->role;

    if ($role === 'admin') {
        return redirect('/admin/dashboard');
    } elseif ($role === 'guru') {
        return redirect('/guru/dashboard');
    } else {
        return redirect('/siswa/dashboard');
    }
}

    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login');
    }
}