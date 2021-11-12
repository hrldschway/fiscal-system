<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AllotmentReleaseOrder extends Controller
{
    public function index()
    {
        return view('allotmentReleaseOrder.index');
    }

    public function create()
    {
        return view('allotmentReleaseOrder.create');
    }
}
