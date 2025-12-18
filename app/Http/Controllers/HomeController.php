<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        if (Auth::user()->role == 'hr') {
            //Jika role adalah hr maka tampilkan dashboard hr
            return view('dashboard');
        } else  {
            // Jika role adalah karyawan , maka buka dashboard karyawan 
            return view('dashboard_karyawan');
        }
    }
}
