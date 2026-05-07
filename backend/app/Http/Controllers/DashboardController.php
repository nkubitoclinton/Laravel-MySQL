<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $userCount = User::count();
        $recentUsers = User::latest()->take(5)->get();

        return view('dashboard', [
            'userCount' => $userCount,
            'recentUsers' => $recentUsers,
        ]);
    }
}
