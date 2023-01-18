<?php

namespace App\Exports;

use App\Models\FundAccount;
use App\Models\FundAccountItem;
use App\Models\ResponsibilityCenter;
use App\Models\ResponsibilityCenterType;
use Carbon\Carbon;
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

class SaaobLumpSumExport implements FromCollection, ShouldAutoSize, WithHeadings, WithColumnFormatting, WithCustomStartCell, WithStyles
{
    use Exportable;

    private $saaobDataCount;
    public $responsibilityCenterTypeId, $fundAccountId;
    public $startDate, $endDate;

    protected function getResponsibilityCenterTypes()
    {
        $responsibilityCenterTypes = ResponsibilityCenterType::select('id')->selectRaw('UPPER(name) as name')
            ->when(ResponsibilityCenterType::where('id', $this->responsibilityCenterTypeId)->exists(), function ($query) {
                $query->where('id', $this->responsibilityCenterTypeId);
            })->when(FundAccount::where('id', $this->fundAccountId)->exists(), function ($query) {
                $query->whereIn(
                    'id',
                    ResponsibilityCenter::select('responsibility_center_type_id')->distinct()
                        ->whereIn(
                            'id',
                            FundAccountItem::select('responsibility_center_id')->distinct()
                                ->where('fund_account_id', $this->fundAccountId)->pluck('responsibility_center_id')
                        )->pluck('responsibility_center_type_id')
                );
            })->get();

        $responsibilityCenterTypes->each(function ($responsibilityCenterType) {
            $responsibilityCenterType['responsibilityCenters'] = $responsibilityCenterType
                ->getResponsibilityCentersByFundAccount($this->fundAccountId);
            $responsibilityCenterType['responsibilityCenters']->each(function ($responsibilityCenter) {
                $responsibilityCenter['allotmentClasses'] = $responsibilityCenter->getAllotmentClasses(
                    ['startDate' => $this->startDate, 'endDate' => $this->endDate]
                );
                $responsibilityCenter['responsibility_center_appropriation'] = $responsibilityCenter['allotmentClasses']->sum(function ($chartOfAccounts) {
                    return $chartOfAccounts->sum('appropriation');
                });
                $responsibilityCenter['responsibility_center_allotment'] = $responsibilityCenter['allotmentClasses']->sum(function ($chartOfAccounts) {
                    return $chartOfAccounts->sum('allotment');
                });
                $responsibilityCenter['responsibility_center_obligation'] = $responsibilityCenter['allotmentClasses']->sum(function ($chartOfAccounts) {
                    return $chartOfAccounts->sum('obligation');
                });
                $responsibilityCenter['responsibility_center_appropriation_balance'] = $responsibilityCenter['allotmentClasses']->sum(function ($chartOfAccounts) {
                    return $chartOfAccounts->sum('appropriation_balance');
                });
                $responsibilityCenter['responsibility_center_allotment_balance'] = $responsibilityCenter['allotmentClasses']->sum(function ($chartOfAccounts) {
                    return $chartOfAccounts->sum('allotment_balance');
                });
                return $responsibilityCenter;
            });
            $responsibilityCenterType['responsibility_center_type_appropriation'] = $responsibilityCenterType['responsibilityCenters']->sum('responsibility_center_appropriation');
            $responsibilityCenterType['responsibility_center_type_allotment'] = $responsibilityCenterType['responsibilityCenters']->sum('responsibility_center_allotment');
            $responsibilityCenterType['responsibility_center_type_obligation'] = $responsibilityCenterType['responsibilityCenters']->sum('responsibility_center_obligation');
            $responsibilityCenterType['responsibility_center_type_appropriation_balance'] = $responsibilityCenterType['responsibilityCenters']->sum('responsibility_center_appropriation_balance');
            $responsibilityCenterType['responsibility_center_type_allotment_balance'] = $responsibilityCenterType['responsibilityCenters']->sum('responsibility_center_allotment_balance');
            return $responsibilityCenterType;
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

    public function collection()
    {
        $data = collect();

        foreach ($responsibilityCenterTypes = $this->getResponsibilityCenterTypes() as $responsibilityCenterType) {
            $data->push([$responsibilityCenterType->name, null, null, null, null, null, null]);
            foreach ($responsibilityCenterType->responsibilityCenters as $responsibilityCenter) {
                $data->push([$responsibilityCenter->code . ' ' . $responsibilityCenter->title, null, null, null, null, null, null]);
                foreach ($responsibilityCenter->allotmentClasses as $allotmentClass => $chartOfAccounts) {
                    $data->push([Str::upper($allotmentClass), null, null, null, null, null, null]);
                    foreach ($chartOfAccounts as $chartOfAccount) {
                        $data->push([
                            $chartOfAccount->name, $chartOfAccount->code, $chartOfAccount->appropriation, $chartOfAccount->allotment,
                            $chartOfAccount->obligation, $chartOfAccount->appropriation_balance, $chartOfAccount->allotment_balance
                        ]);
                    }
                    $data->push([
                        Str::upper('TOTAL ' . $allotmentClass), null, $chartOfAccounts->sum('appropriation'),
                        $chartOfAccounts->sum('allotment'), $chartOfAccounts->sum('obligation'),
                        $chartOfAccounts->sum('appropriation_balance'), $chartOfAccounts->sum('allotment_balance'),
                    ]);
                }
                $data->push([
                    $responsibilityCenter->title, null, $responsibilityCenter->responsibility_center_appropriation,
                    $responsibilityCenter->responsibility_center_allotment, $responsibilityCenter->responsibility_center_obligation,
                    $responsibilityCenter->responsibility_center_appropriation_balance, $responsibilityCenter->responsibility_center_allotment_balance,
                ]);
            }
            $data->push([
                $responsibilityCenterType->name, null, $responsibilityCenterType->responsibility_center_type_appropriation,
                $responsibilityCenterType->responsibility_center_type_allotment, $responsibilityCenterType->responsibility_center_type_obligation,
                $responsibilityCenterType->responsibility_center_type_appropriation_balance, $responsibilityCenterType->responsibility_center_type_allotment_balance,
            ]);
        }
        $this->saaobDataCount = $data->count();
        return $data;
    }
}
