<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DisbursementVoucherController extends Controller
{
    public function index()
    {
        return view('disbursementVoucher/index');
    }

    public function show()
    {
        return view('disbursementVoucher/show');
    }

    public function create()
    {
        return view('disbursementVoucher/create');
    }
}
