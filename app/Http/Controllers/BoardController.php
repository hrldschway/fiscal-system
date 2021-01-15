<?php

namespace App\Http\Controllers;

use App\Enums\Department;
use App\Models\Board;
use App\Models\Card;
use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class BoardController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
    }

    // public function budget()
    // {
    //     return view('budget.index');
    // }

    // public function accounting()
    // {
    //     return view('accounting.index');
    // }

    // public function treasury()
    // {
    //     return view('treasury.index');
    // }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Board  $board
     * @return \Illuminate\Http\Response
     */
    public function show($department)
    {
        $tasks = Task::whereHas('board', function ($query) use ($department) {
            $query->where('department', $department);   
        })->get();
        
        $board = Board::where('name', DEPARTMENT::{Str::upper($department)}())->first();
        
        $firstTask = $tasks->first();
        
        $board = Board::where('department', DEPARTMENT::{Str::upper($department)}())->first();

        $cards = Card::all();
        
        return view(strtolower($department) . '.index', compact('tasks', 'board', 'cards', 'firstTask'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Board  $board
     * @return \Illuminate\Http\Response
     */
    public function edit(Board $board)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Board  $board
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Board $board)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Board  $board
     * @return \Illuminate\Http\Response
     */
    public function destroy(Board $board)
    {
        //
    }
}
