<?php

namespace App\Http\Controllers;

use App\Enums\DocumentHistoryType;
use Illuminate\Http\Request;

class DocumentHistoryController extends Controller
{
    public function index($reportType)
    {
        $reportType = urldecode($reportType);
        if(!DocumentHistoryType::hasValue($reportType)) {
            return redirect()->back()->withError('Please select a valid report type.');
        }

        return view('report.documentHistory.index', compact('reportType'));
    }
}
