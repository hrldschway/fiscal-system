<?php

namespace App\Exports;

use App\Models\Creditor;
use Illuminate\Contracts\Support\Responsable;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class CreditorsExport implements FromQuery, Responsable, WithHeadings, WithMapping, ShouldAutoSize
{
    use Exportable;
    
    /**
     * The name of file to be exported.
     *
     * @return string
     */
    private $fileName = 'creditor.xlsx';

    /**
     * Prepare the creditor model for querying.
     *
     * @return void
     */
    public function query()
    {
        return Creditor::latest();
    }

    /**
     * Set the headings of excel file.
     *
     * @return array
     */
    public function headings(): array
    {
        return [
            'Name',
            'Office',
            'Address',
            'TIN',
            'Contact Number',
        ];
    }

    /**
     * @var \App\Models\Creditor $creditor
     *
     * @return array
     */
    public function map($creditor): array
    {
        return [
            $creditor->name,
            $creditor->office,
            $creditor->address,
            $creditor->tin,
            $creditor->contact_number,
        ];
    }
}

