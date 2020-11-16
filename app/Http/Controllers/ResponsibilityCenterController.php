<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ResponsibilityCenterController extends Controller
{
    public function index()
    {
        return view('responsibilityCenter/index');
    }

    public function show()
    {
        return view('responsibilityCenter/show');
    }

    public function create()
    {
        return view('responsibilityCenter/create');
    }
}
