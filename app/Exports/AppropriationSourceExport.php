<?php

namespace App\Exports;

use App\Models\AppropriationSource;
use Illuminate\Contracts\Support\Responsable;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class AppropriationSourceExport implements FromQuery, WithHeadings, WithMapping, ShouldAutoSize, Responsable
{
    use Exportable;

    private Request $request;

    private $fileName = "appropriation-sources-report.xlsx";

    public function __construct(Request $request)
    {
        $this->request = $request;
    }

    /**
     * Prepare the model for querying.
     *
     * @return void
     */
    public function query()
    {
        return AppropriationSource::when($this->request->appropriationSource != 'All', function ($query) {
                $query->where('title', $this->request->appropriationSource);
            })->whereHas('appropriationAdjustments', function($query) {
                $query->whereBetween('date_of_entry', [$this->request->startDate, $this->request->endDate]);
            })->latest();
    }

    /**
     * Set the headings of excel file.
     *
     * @return array
     */
    public function headings(): array
    {
        return [
            'APPROPRIATION SOURCE',
            'LEGAL BASIS',
            'TOTAL AMOUNT',
        ];
    }

    /**
     * @var \App\Models\AppropriationSource $appropriationSource
     * 
     * @return array
     */
    public function map($appropriationSource): array
    {
        $amount = $appropriationSource->getAppropriationAdjustmentAmount(
            ['startDate' => $this->request->startDate, 'endDate' => $this->request->endDate]) ?? 0;

        return [
            $appropriationSource->title,
            $appropriationSource->description,
            $amount,
        ];
    }
}
