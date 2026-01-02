<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function umum()
    {
        return view('dashboardUmum');
    }

    public function login()
    {
        return view('dashboardLogin');
    }
}


