<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();

        $request->session()->regenerate();

        // Tambah logic redirect berdasarkan role
        $user = Auth::user();
        switch ($user->role) {
            case 'Deskprint':
                return redirect('/deskprint');
            case 'Cashier':
                return redirect('/cashier');
            case 'Operator A3':
                return redirect('/operator-a3');
            case 'Operator Large Format':
                return redirect('/operator-large-format');
            case 'Finishing':
                return redirect('/finishing');
            case 'CS':
            case 'SPV':
                return redirect()->route('dashboard');
            default:
                return redirect()->route('dashboard');
        }
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
}