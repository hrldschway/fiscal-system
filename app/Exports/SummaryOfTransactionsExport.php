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

class SummaryOfTransactionsExport implements FromQuery, WithHeadings, WithMapping, ShouldAutoSize, Responsable
{
    use Exportable;

    private Request $request;

    private $fileName = "summary-of-transactions.xlsx";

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
        return Card::whereBetween('created_at', [$this->request->startDate, $this->request->endDate])
            ->when($this->request->isPaid == 'paid', function ($query) {
                $query->whereHas('modeOfPayments');
            })->when($this->request->isPaid == 'unpaid', function ($query) {
                $query->whereDoesntHave('modeOfPayments');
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
            'OBR No.',
            'DATE OF ENTRY',
            'VOUCHER No. & Date',
            'PAYEE',
            'PARTICULARS',
            'STATUS',
            'TOTAL AMOUNT',
        ];
    }

    /**
     * @var \App\Models\Card $card
     * 
     * @return array
     */
    public function map($card): array
    {
        $voucher = object_get($card->voucher, 'reference_number', null) . ' - ' . object_get($card->voucher, 'amount', null);

        $itemCount = 1;
        $particulars = '';

        foreach ($card->cardItems as $cardItem) {
            $particulars .= $cardItem->chartOfAccount->name;

            if ($card->cardItems->count() > 1 && $itemCount < $card->cardItems->count()) {
                $itemCount += 1;
                $particulars .= ' | ';
            }
        }

        return [
            $card->obligation_number,
            date('F j, Y', strtotime($card->created_at)),
            $card->voucher ? $voucher : null,
            $card->payeeable->name,
            $particulars,
            $card->modeOfPayment ? 'Paid' : 'Unpaid',
            $card->amount,
        ];
    }
}
