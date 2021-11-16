<?php

namespace App\Exports;

use App\Models\Checklist;
use Illuminate\Contracts\Support\Responsable;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class ChecklistExport implements FromQuery, Responsable, WithHeadings, WithMapping, ShouldAutoSize
{
    use Exportable;
    private Request $request;

    public function __construct(Request $request)
    {
        $this->request = $request;
    }
    /**
     * The name of file to be exported.
     *
     * @return string
     */
    private $fileName = 'checklist.xlsx';

    /**
     * Prepare the creditor model for querying.
     *
     * @return void
     */
    public function query()
    {
        return Checklist::latest();
    }

    /**
     * Set the headings of excel file.
     *
     * @return array
     */
    public function headings(): array
    {
        return [
            'Code',
            'Description',
        ];
    }

    /**
     * @var \App\Models\Checklist $checklist
     *
     * @return array
     */
    public function map($checklist): array
    {
        return [
            $checklist->code,
            $checklist->description,
        ];
    }
}

