<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ObligationRequestController extends Controller
{
    public function index()
    {
        return view('obligationRequest/index');
    }

    public function show()
    {
        return view('obligationRequest/show');
    }

    public function create()
    {
        return view('obligationRequest/create');
    }
}
