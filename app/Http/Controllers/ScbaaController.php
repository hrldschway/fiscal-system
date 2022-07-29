<?php

namespace App\Http\Controllers;

use App\Models\Scbaa;
use Illuminate\Http\Request;

class ScbaaController extends Controller
{
    public function index()
    {
        return view('scbaa.index');
    }
}
