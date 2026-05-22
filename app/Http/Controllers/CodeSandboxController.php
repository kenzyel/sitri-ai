<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CodeSandboxController extends Controller
{
    public function index()
    {
        return view('code-sandbox');
    }
}