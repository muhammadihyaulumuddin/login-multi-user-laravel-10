<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{
    function index()
    {
        // Redirect to role-specific dashboard
        $user = Auth::user();

        switch ($user->role) {
            case 'user':
                return redirect('/admin/user');
            case 'staff':
                return redirect('/admin/staff');
            case 'admin':
                return redirect('/admin/admin');
            default:
                return view('admin');
        }
    }

    function user()
    {
        return view('dashboard-user');
    }

    function staff()
    {
        return view('dashboard-staff');
    }

    function admin()
    {
        return view('dashboard-admin');
    }
}
