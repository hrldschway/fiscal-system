<?php

namespace App\Imports;

use App\Models\ChartOfAccount;
use Maatwebsite\Excel\Concerns\Importable;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithValidation;

class ChartOfAccountsImport implements ToModel, WithValidation, WithHeadingRow
{
    use Importable;
    /**
    * @param array $row
    *
    * @return \Illuminate\Database\Eloquent\Model|null
    */
    public function model(array $row)
    {
        $chartOfAccount = ChartOfAccount::find($row['id']);

        return $chartOfAccount ? $chartOfAccount->fill($row) : new ChartOfAccount($row);
    }

     /**
     * Get the validation rules that apply to the row.
     *
     * @return array
     */
    public function rules(): array
    {
        return [
            '*.id' => ['nullable', 'exists:chart_of_accounts,id'],
            '*.parent_id' => ['nullable'],
            '*.code' => ['required'],
            '*.name' => ['required']
        ];
    }
}
