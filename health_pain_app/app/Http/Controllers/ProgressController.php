<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProgressController extends Controller
{
    // Progress Chart Page
    public function index()
    {
        return view('progress'); // resources/views/progress.blade.php
    }
}