<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class VideoGeneratorController extends Controller
{
    public function index()
    {
        return view('video-generator');
    }
}