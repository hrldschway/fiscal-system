<?php

namespace App\Imports;

use App\Models\ResponsibilityCenter;
use Maatwebsite\Excel\Concerns\Importable;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;

class ResponsibilityCentersImport implements ToModel, WithValidation, WithHeadingRow
{
    use Importable;
    /**
    * @param array $row
    *
    * @return \Illuminate\Database\Eloquent\Model|null
    */
    public function model(array $row)
    {
        $responsibilityCenter = ResponsibilityCenter::find($row['id']);

        return $responsibilityCenter ? $responsibilityCenter->fill($row) : new ResponsibilityCenter($row);
    }

     /**
     * Get the validation rules that apply to the row.
     *
     * @return array
     */
    public function rules(): array
    {
        return [
            '*.id' => ['nullable', 'exists:responsibility_centers,id'],
            '*.responsibility_center_type_id' => ['nullable'],
            '*.code' => ['required'],
            '*.title' => ['required'],
            '*.acronym' => ['required'],
            '*.description' => ['required'],
            '*.type' => ['nullable']
        ];
    }
}
