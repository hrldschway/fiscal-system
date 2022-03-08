<?php

namespace App\Http\Controllers;

use App\Enums\Department;
use App\Enums\Report;
use App\Enums\SignatoryLocation;
use App\Enums\UserRole;
use App\Http\Requests\SignatoryRequest;
use App\Models\Board;
use App\Models\Signatory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Spatie\Permission\Models\Role;

class SignatoryController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('signatory.index');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $reports = Report::getValues();
        $locations = SignatoryLocation::getValues();

        return view('signatory.create', compact('reports', 'locations'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(SignatoryRequest $request)
    {
        $signatory = new Signatory($request->validated());
        $signatory->save();
        
        return redirect()->route('signatories.index')->withStatus('Signatory was added!');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Signatory  $signatory
     * @return \Illuminate\Http\Response
     */
    public function destroy(Signatory $signatory)
    {
        $signatory->delete();

        return redirect()->route('signatories.index')->withStatus('Signatory was deleted!');
    }

    public function boards(Request $request)
    {
        $boards = Board::where('department', '!=', Department::MAYORS_OFFICE);
        
        if (auth()->user()->hasAnyRole([UserRole::BUDGET_ADMIN, UserRole::BUDGET_OFFICER])) {
            $boards->where('department', Department::BUDGET);
        }

        if (auth()->user()->hasAnyRole([UserRole::ACCOUNTING_ADMIN, UserRole::ACCOUNTING_OFFICER])) {
            $boards->where('department', Department::ACCOUNTING);
        }

        if (auth()->user()->hasAnyRole([UserRole::TREASURY_ADMIN, UserRole::TREASURY_OFFICER])) {
            $boards->where('department', Department::TREASURY);
        }

        $boards->select('id')
            ->selectRaw("CONCAT(
                IFNULL(name, ''),
                IF(department IS NULL, '',
                CONCAT(' (', department , ')')))
                as text");

        if ($request->search) {
            $boards->where(function ($query) use ($request) {
                $query->where('name', 'LIKE', '%' . $request->search . '%')
                    ->orWhere('department', 'LIKE', '%' . $request->search . '%');
            });
        }

        $boards = $boards->paginate(5);

        return response()->json([
            'results' => $boards->items(),
            'hasMorePages' => $boards->hasMorePages()
        ]);
    }

    public function getPositions(Request $request)
    {
        $board = Board::find($request->boardId);
        $positions = Signatory::pluck('position');

        $roles = Role::query();

        $roles->select('id')
            ->selectRaw("name as text");

        if ($request->search) {
            $roles->where('name', 'LIKE', '%' . $request->search . '%');
        }

        if ($board) {
            $roles->where('name', 'LIKE', '%' . $board->name . '%');
        }

        if ($positions) {
            $roles->whereNotIn('name', $positions);
        }

        $roles = $roles->paginate();

        return response()->json([
            'results' => $roles->items(),
            'hasMorePages' => $roles->hasMorePages(),
        ]);
    }
}
