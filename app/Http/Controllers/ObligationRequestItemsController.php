<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ObligationRequestItemsController extends Controller
{
    public function index()
    {
        return view('obligationRequestItems/index');
    }

    public function show()
    {
        return view('obligationRequestItems/show');
    }

    public function create()
    {
        return view('obligationRequestItems/create');
    }
}
