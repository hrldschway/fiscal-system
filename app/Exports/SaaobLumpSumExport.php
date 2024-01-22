<?php

namespace App\Exports;

use App\Models\FundAccount;
use App\Models\FundAccountItem;
use App\Models\ResponsibilityCenter;
use App\Models\ResponsibilityCenterType;
use Carbon\Carbon;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use Maatwebsite\Excel\Concerns\WithCustomStartCell;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class SaaobLumpSumExport implements FromCollection, ShouldAutoSize, ShouldQueue, WithHeadings, WithColumnFormatting, WithCustomStartCell, WithStyles
{
    use Exportable, Queueable;

    public $responsibilityCenterTypeId, $fundAccountId;
    public $startDate, $endDate;

    protected function getResponsibilityCenterTypeQuery()
    {
        $responsibilityCenterTypes = ResponsibilityCenterType::select('id', 'name')
            ->when(ResponsibilityCenterType::where('id', $this->responsibilityCenterTypeId)->exists(), function ($query) {
                $query->where('id', $this->responsibilityCenterTypeId);
            })
            ->when(FundAccount::where('id', $this->fundAccountId)->exists(), function ($query) {
                $query->whereIn(
                    'id',
                    ResponsibilityCenter::select('responsibility_center_type_id')->distinct()
                        ->whereIn(
                            'id',
                            FundAccountItem::select('responsibility_center_id')->distinct()
                                ->where('fund_account_id', $this->fundAccountId)->pluck('responsibility_center_id')
                        )->pluck('responsibility_center_type_id')
                );
            })
            ->whereIn(
                'id',
                DB::table('responsibility_centers as rc')
                    ->select('rc.responsibility_center_type_id')->distinct()
                    ->crossJoin('chart_of_accounts as coa')
                    ->whereExists(function ($query) {
                        $query->from('appropriation_adjustments')
                            ->where('appropriation_adjustments.amount', '>', 0)
                            ->whereRaw('`appropriation_adjustments`.`chart_of_account_id` = `coa`.`id`')
                            ->whereRaw('`appropriation_adjustments`.`responsibility_center_id` = `rc`.`id`')
                            ->whereBetween('appropriation_adjustments.date_of_entry', [$this->startDate, $this->endDate]);
                    })->pluck('responsibility_center_type_id')
            );
        return $responsibilityCenterTypes;
    }

    protected function getResponsibilityCenterTypes()
    {
        $responsibilityCenterTypes = $this->getResponsibilityCenterTypeQuery()->get();
        $responsibilityCenterTypes->each(function ($responsibilityCenterType) {
            $responsibilityCenterType['responsibilityCenters'] = $responsibilityCenterType
                ->getResponsibilityCentersWithSaaob([$this->startDate, $this->endDate]);
        });

        return $responsibilityCenterTypes;
    }

    public function forResponsibilityCenterType(?string $responsibilityCenterTypeId)
    {
        $this->responsibilityCenterTypeId = $responsibilityCenterTypeId;
        return $this;
    }

    public function forFundAccount(?string $fundAccountId)
    {
        $this->fundAccountId = $fundAccountId;
        return $this;
    }

    public function forStartDate(?string $startDate)
    {
        $this->startDate = $startDate;
        return $this;
    }

    public function forEndDate(?string $endDate)
    {
        $this->endDate = $endDate;
        return $this;
    }

    public function startCell(): string
    {
        return 'A10';
    }

    public function headings(): array
    {
        return [
            'FUNCTION/ PROGRAM PROJECT/ ACTIVITY',
            'ACCOUNT CODE',
            'APPROPRIATION',
            'ALLOTMENT',
            'OBLIGATIONS',
            'APPROPRIATION BALANCE',
            'ALLOTMENT BALANCE'
        ];
    }

    public function columnFormats(): array
    {
        return [
            'C' => NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED2,
            'D' => NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED2,
            'E' => NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED2,
            'F' => NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED2,
            'G' => NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED2,
        ];
    }

    public function styles(Worksheet $sheet)
    {
        $sheet->mergeCells('A1:G1')->setCellValue('A1', 'Republic of the Philippines');
        $sheet->mergeCells('A2:G2')->setCellValue('A2', 'Province of Palawan');
        $sheet->mergeCells('A3:G3')->setCellValue('A3', 'Municipality of Dr. Jose P. Rizal');
        $sheet->mergeCells('A4:G4')->setCellValue('A4', 'MUNICIPAL BUDGET OFFICE');
        $sheet->mergeCells('A5:G5')->setCellValue('A5', null);
        $sheet->mergeCells('A6:G6')->setCellValue('A6', 'STATEMENT OF APPROPRIATION, ALLOTMENTS, OBLIGATIONS, AND BALANCES');
        $sheet->mergeCells('A7:G7')->setCellValue('A7', null);
        $sheet->mergeCells('A8:G8')->setCellValue('A8', (checkIfValidDate($this->startDate) ? Carbon::parse($this->startDate)->format('F j, Y') : Carbon::today()->format('F j, Y'))
            . ' to ' . (checkIfValidDate($this->endDate) ? Carbon::parse($this->endDate)->format('F j, Y') : Carbon::today()->format('F j, Y')));
        $sheet->mergeCells('A9:G9')->setCellValue('A9', null);

        for ($i = 0; $i < 10; $i++) {
            $sheet->getStyle('A' . $i)->getAlignment()->setHorizontal(Alignment::VERTICAL_CENTER);
        }

        $sheet->getStyle('A6')->getFont()->setBold(true);

        return [
            'A:G' => ['font' => ['size' => 15, 'name' => 'Cambria']],
            'C:G' => ['alignment' => ['horizontal' => Alignment::HORIZONTAL_RIGHT]],
        ];
    }

    public function collection(): Collection
    {
        $data = collect();

        foreach ($responsibilityCenterTypes = $this->getResponsibilityCenterTypes() as $responsibilityCenterType) {
            $data->push([$responsibilityCenterType->name, null, null, null, null, null, null]);
            foreach ($responsibilityCenterType->responsibilityCenters as $responsibilityCenter => $allotmentClasses) {
                if ($allotmentClasses instanceof Collection) {
                    $data->push([$responsibilityCenter, null, null, null, null, null, null]);
                    foreach ($allotmentClasses as $allotmentClass => $chartOfAccounts) {
                        if ($chartOfAccounts instanceof Collection) {
                            $data->push([Str::upper($allotmentClass), null, null, null, null, null, null]);
                            foreach ($chartOfAccounts as $chartOfAccount) {
                                $data->push([
                                    object_get($chartOfAccount, 'chart_of_account_name'),
                                    object_get($chartOfAccount, 'chart_of_account_code'),
                                    (float) object_get($chartOfAccount, 'appropriation'),
                                    (float) object_get($chartOfAccount, 'allotment'),
                                    (float) object_get($chartOfAccount, 'obligation'),
                                    (float) object_get($chartOfAccount, 'appropriation_balance'),
                                    (float) object_get($chartOfAccount, 'allotment_balance')
                                ]);
                            }
                        } else {
                            $data->push([
                                $chartOfAccounts->chart_of_account_name,
                                null,
                                (float) $chartOfAccounts->appropriation,
                                (float) $chartOfAccounts->allotment,
                                (float) $chartOfAccounts->obligation,
                                (float) $chartOfAccounts->appropriation_balance,
                                (float) $chartOfAccounts->allotment_balance
                            ]);
                        }
                    }
                    $data->push([null, null, null, null, null, null, null]);
                } else {
                    $data->push([
                        $allotmentClasses->chart_of_account_name,
                        null,
                        $allotmentClasses->appropriation,
                        $allotmentClasses->allotment,
                        $allotmentClasses->obligation,
                        $allotmentClasses->appropriation_balance,
                        $allotmentClasses->allotment_balance
                    ]);
                }
            }
        }

        return $data;
    }
}
