<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use DB;



class HomeController extends Controller
{    
    public function __construct()
    {
        
    }

    /**
     * HomeController list method.
     *
     */
    public function index(Request $req)
    {
        return view('admin.pages.dashboard.home');
    }
}