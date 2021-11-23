<?php

namespace App\Exports;

use App\Models\Employee;
use Illuminate\Contracts\Support\Responsable;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class EmployeesExport implements FromQuery, Responsable, WithHeadings, WithMapping, ShouldAutoSize
{
    use Exportable;
    
    /**
     * The name of file to be exported.
     *
     * @return string
     */
    private $fileName = 'employee.xlsx';

    /**
     * Prepare the employee model for querying.
     *
     * @return void
     */
    public function query()
    {
        return Employee::orderBy('id', 'asc');
    }

    /**
     * Set the headings of excel file.
     *
     * @return array
     */
    public function headings(): array
    {
        return [
            'ID',
            'Employee Number',
            'Name',
            'Contact Number',
            'Office',
            'Email',
            'Responsibility Center',
        ];
    }

    /**
     * @var \App\Models\Employee $employee
     *
     * @return array
     */
    public function map($employee): array
    {
        return [
            $employee->id,
            $employee->employee_number,
            $employee->name,
            $employee->contact_number,
            $employee->office,
            $employee->email,
            $employee->responsibilityCenter ? $employee->responsibilityCenter->title : " "
        ];
    }
}

