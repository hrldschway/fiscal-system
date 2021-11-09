<?php

namespace App\Exports;

use App\Models\Card;
use Illuminate\Contracts\Support\Responsable;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class CardsExport implements FromQuery, Responsable, WithHeadings, WithMapping, ShouldAutoSize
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
    private $fileName = 'obligation_request.xlsx';

    /**
     * Prepare the card model for querying.
     *
     * @return void
     */
    public function query()
    {
        return Card::when($this->request->state != 'All', function ($query) {
            $query->where('state', $this->request->state);
        })->when($this->request->sort, function ($query) {
            $query->orderBy('created_at', $this->request->sort);
        });
    }

    /**
     * Set the headings of excel file.
     *
     * @return array
     */
    public function headings(): array
    {
        return [
            'OBR #',
            'Payee',
            'Amount',
            'Department',
            'Task',
            'State',
        ];
    }

    /**
     * @var \App\Models\Card $card
     *
     * @return array
     */
    public function map($card): array
    {
        return [
            $card->obligation_number,
            $card->payeeable->name,
            $card->amount,
            $card->boards->first()->department,
            $card->tasks->first()->name,
            $card->state
        ];
    }
}

