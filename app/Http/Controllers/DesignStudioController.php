<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DesignStudioController extends Controller
{
    public function index()
    {
        return view('design-studio');
    }
}