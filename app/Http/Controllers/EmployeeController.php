<?php

namespace App\Http\Controllers;

use App\Enums\Gender;
use App\Enums\Grade;
use App\Enums\JobState;
use App\Http\Requests\EmployeeRequest;
use App\Models\Employee;
use App\Models\ResponsibilityCenter;
use Illuminate\Http\Request;

use function GuzzleHttp\Promise\all;

class EmployeeController extends Controller
{
    public function index()
    {
        $employees = Employee::all()->sortByDesc('id');

        return view('employee.index', compact('employees'));
    }

    public function show()
    {
        return view('employee/show');
    }

    public function create()
    {
        $genders = array_values(Gender::asArray());
        $jobStates = array_values(JobState::asArray());
        $grades = array_values(Grade::asArray());
        $responsibilityCenters = ResponsibilityCenter::all('id', 'title');

        return view('employee.create', compact('genders', 'jobStates', 'grades', 'responsibilityCenters'));
    }
    
    public function store(EmployeeRequest $request)
    {
        $employee = new Employee($request->validated());
        $employee->save();

        return redirect()->route('employees.index');
    }

    public function update()
    {

    }

    public function destroy(){

    }
}
