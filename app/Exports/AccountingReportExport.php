<?php

namespace App\Exports;

use App\Enums\Department;
use App\Models\Card;
use Carbon\Carbon;
use Illuminate\Contracts\Support\Responsable;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class AccountingReportExport implements FromQuery, WithHeadings, WithMapping, ShouldAutoSize, Responsable
{
    use Exportable;

    private Request $request;

    private $fileName = "accounting-report.xlsx";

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
        return Card::whereHas('boards', function ($query) {
                $query->where('department', '!=', Department::BUDGET);
            })->where('accounting_received_date', '!=', null)
            ->whereBetween('created_at', [$this->request->startDate, $this->request->endDate])

            // ->when($this->request->selectedFundAccount != 'All', function ($query) {
            //     $query->whereHas('chartOfAccount', function ($query) {
            //         $query->whereHas('allotmentReleaseOrderItems', function ($query) {
            //             $query->where('state', AroState::APPROVED)
            //                 ->whereHas('allotmentReleaseOrder', function ($query) {
            //                     $query->where('fund_account_id', $this->request->selectedFundAccount);
            //                 });
            //         });
            //     });
            // })

            ->when($this->request->selectedFundAccount != 'All', function ($query) {
                $query->whereHas('responsibilityCenter', function ($query) {
                    $query->whereHas('fundAccountItems', function ($query) {
                        $query->where('fund_account_id', $this->request->selectedFundAccount);
                    });
                });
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
            'Voucher No.',
            'Reviewer',
            'Approver',
            'Transaction Date',
            'Fund',
            'Date Received',
            'Date Forwarded',
            'Status',
            'Amount',
        ];
    }

    /**
     * @var \App\Models\Card $card
     * 
     * @return array
     */
    public function map($card): array
    {
        $voucher = object_get($card->voucher, 'reference_number', null);
        return [
            $card->obligation_number,
            $voucher,
            $card->reviewer,
            $card->approver,
            Carbon::parse($card->created_at)->format('F j, Y'),
            $card->fund_account,
            Carbon::parse($card->accounting_received_date)->format('F j, Y'),
            $card->accounting_forwarded_date,
            $card->state,
            $card->amount,
        ];
    }
}
