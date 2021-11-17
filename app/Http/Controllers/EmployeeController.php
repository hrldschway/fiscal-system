<?php

namespace App\Http\Controllers;

use App\Enums\Gender;
use App\Enums\Grade;
use App\Enums\JobState;
use App\Exports\EmployeesExport;
use App\Http\Requests\EmployeeRequest;
use App\Imports\EmployeesImport;
use App\Models\Employee;
use App\Models\ResponsibilityCenter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Maatwebsite\Excel\Facades\Excel;

use function GuzzleHttp\Promise\all;

class EmployeeController extends Controller
{
    public function index()
    {
        $employees = Employee::all()->sortByDesc('id');
        $employees = Employee::paginate(15);

        return view('employee.index', compact('employees'));
    }

    public function show(Employee $employee)
    {
        return view('employee.show', compact('employee'));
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

    public function edit(Employee $employee)
    {
        $genders = array_values(Gender::asArray());
        $jobStates = array_values(JobState::asArray());
        $grades = array_values(Grade::asArray());
        $responsibilityCenters = ResponsibilityCenter::all('id', 'title');

        return view('employee.edit', compact('employee', 'genders', 'jobStates', 'grades', 'responsibilityCenters'));
    }

    public function update(EmployeeRequest $request, Employee $employee)
    {
        $employee->fill(collect($request->validated())->except('password')->toArray());
        if($request->password) {
            $employee->password = $request->password;
        }

        $employee->save();

        return redirect()->route('employees.index');
    }

    public function destroy(Employee $employee)
    {
        $employee->delete();

        return redirect()->route('employees.index');
    }
    
    public function export()
    {
        return new EmployeesExport();
    }

    public function importForm()
    {
        return view('employee.import');
    }

    public function import(Request $request) 
    {
        Validator::make(
            $request->all(),
            ['file' => ['bail', 'required', 'mimes:xls,xlsx']],
            ['file.mimes' => 'Please upload an excel file.']
        )->validate();

        (new EmployeesImport)->import($request->file('file'));

        return redirect()->route('employees.index')->withStatus('Employees was imported!');
    }

    public function getResponsibilityCenters(Request $request)
    {
        $responsibilityCenters = ResponsibilityCenter::query();
        $responsibilityCenters->select('id')
            ->selectRaw("CONCAT(
                IFNULL(code, ''),
                IF(title IS NULL, '',
                CONCAT(' (', title , ')')))
                as text");
        if ($request->search) {
            $responsibilityCenters->where('code', 'LIKE', '%' . $request->search . '%')
                ->orWhere('title', 'LIKE', '%' . $request->search . '%');
        }
        $responsibilityCenters = $responsibilityCenters->paginate(5);

        return response()->json([
            'results' => $responsibilityCenters->items(),
            'hasMorePages' => $responsibilityCenters->hasMorePages()
        ]);
    }
}
