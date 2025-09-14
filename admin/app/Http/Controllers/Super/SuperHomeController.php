<?php

namespace App\Http\Controllers\Super;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class SuperHomeController extends Controller
{
    //
    public function home()
    {
        return view('admin.home');
    }
    public function superHome()
    {
        return view('super_admin.home');
    }
}
