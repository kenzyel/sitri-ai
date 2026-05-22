<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ImageGeneratorController extends Controller
{
    public function index()
    {
        return view('image-generator');
    }
}