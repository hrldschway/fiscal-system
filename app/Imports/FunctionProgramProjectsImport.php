<?php

namespace App\Imports;

use App\Models\FunctionProgramProject;
use Maatwebsite\Excel\Concerns\Importable;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;

class FunctionProgramProjectsImport implements ToModel, WithHeadingRow, WithValidation
{
    use Importable;

    /**
    * @param array $row
    *
    * @return \Illuminate\Database\Eloquent\Model|null
    */
    public function model(array $row)
    {
        $functionProgramProject = FunctionProgramProject::find($row['id']);

        return $functionProgramProject ? $functionProgramProject->fill($row) : new FunctionProgramProject($row);
    }

    /**
     * Get the validation rules that apply to the row.
     *
     * @return array
     */
    public function rules(): array
    {
        return [
            '*.id' => ['nullable', 'exists:function_program_projects,id'],
            '*.name' => ['required'],
            '*.code' => ['required'],
            '*.description' => ['required']
        ];
    }
}
