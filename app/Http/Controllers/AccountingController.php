<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Checklist;
use App\Models\Task;

class AccountingController extends Controller
{
    public function index()
    {
        return view('accounting.index');
    }

    public function details(Task $task)
    {
        $checklists = Checklist::where('task_id', $task->id)->get();

        return view('accounting.details', compact('checklists'));
    }
}
