<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RedirectController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        
        if ($user->role === 'owner') {
            return redirect()->route('owner.dashboard');
        }
        if ($user->role === 'admin') {
            return redirect()->route('admin.dashboard');
        }
        if ($user->role === 'kasir') {
            return redirect()->route('kasir.orders');
        }
        
        return redirect()->route('redirect');
    }
}