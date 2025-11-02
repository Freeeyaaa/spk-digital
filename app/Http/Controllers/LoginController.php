<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class LoginController extends Controller
{
    protected function authenticated(Request $request, $user) {
        switch ($user->role) {
            case 'Deskprint': return redirect('/deskprint');
            case 'Cashier': return redirect('/cashier');
            case 'Operator A3': return redirect('/operator-a3');
            case 'Operator Large Format': return redirect('/operator-large-format');
            case 'Finishing': return redirect('/finishing');
            case 'CS': return redirect('/dashboard');
            case 'SPV': return redirect('/manage-users');
            default: return redirect('/dashboard');
        }
    }
}
