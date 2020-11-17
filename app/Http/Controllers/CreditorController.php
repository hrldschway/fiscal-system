<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CreditorController extends Controller
{
    public function index()
    {
        return view('creditor/index');
    }

    public function show()
    {
        return view('creditor/show');
    }

    public function create()
    {
        return view('creditor/create');
    }
}
