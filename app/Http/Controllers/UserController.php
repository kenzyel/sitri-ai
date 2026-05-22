<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class UserController extends Controller
{
    /**
     * Show profile page
     */
    public function profile()
    {
        return view('profile');
    }
    
    /**
     * Show settings page
     */
    public function settings()
    {
        return view('settings');
    }
}