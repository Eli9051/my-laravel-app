<?php

namespace App\Http\Controllers\HRMS;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DashboardController extends Controller

{
public function index()
{
    // Pastikan ini return ke 'hrms.index' bukan 'home' atau 'dashboard'
    return view('hrms.index');
}

    //
}
