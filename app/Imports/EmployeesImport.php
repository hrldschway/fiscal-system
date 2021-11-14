<?php

namespace App\Imports;

use App\Models\Employee;
use Maatwebsite\Excel\Concerns\Importable;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;

class EmployeesImport implements ToModel, WithHeadingRow, WithValidation
{
    use Importable;

    /**
    * @param array $row
    *
    * @return \Illuminate\Database\Eloquent\Employee $employee
    */
    public function model(array $row)
    {
        $employee = Employee::find($row['id']);

        return $employee ? $employee->fill($row) : new Employee($row);
    }

     /**
     * Get the validation rules that apply to the row.
     *
     * @return array
     */
    public function rules(): array
    {
        return [
            '*.id' => ['nullable', 'exists:employees,id'],
            '*.responsibility_center_id' => ['nullable'],
            '*.employee_number' => ['required'],
            '*.first_name' => ['required'],
            '*.middle_name' => ['nullable'],
            '*.last_name' => ['required'],
            '*.email' => ['nullable'],
            '*.contact_number' => ['nullable'],
            '*.office' => ['nullable'],
            '*.address' => ['nullable'],
            '*.gender' => ['nullable'],
            '*.job_title' => ['nullable'],
            '*.job_description' => ['nullable'],
            '*.job_state' => ['nullable'],
            '*.grade' => ['nullable'],
        ];
    }
}
