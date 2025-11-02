<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class SpvController extends Controller
{
    public function index()
    {
        $users = User::all();
        return view('manage-users', compact('users'));
    }

    public function createUser(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8',
            'role' => 'required|in:Deskprint,Cashier,Operator A3,Operator Large Format,Finishing,CS,SPV',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
        ]);

        return redirect('/manage-users')->with('success', 'User berhasil dibuat!');
    }

    public function resetPassword($id, Request $request)
    {
        $request->validate([
            'password' => 'required|string|min:8',
        ]);

        $user = User::find($id);
        if (!$user) {
            return redirect('/manage-users')->with('error', 'User tidak ditemukan!');
        }

        $user->update(['password' => Hash::make($request->password)]);
        return redirect('/manage-users')->with('success', 'Password berhasil direset!');
    }
}
