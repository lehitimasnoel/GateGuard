<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        if ($user->role === 'administrator') {
            return view('dashboard.admin');
        }

        if ($user->role === 'security_guard') {
            return view('dashboard.guard');
        }

        abort(403, 'Unauthorized access.');
    }
}
